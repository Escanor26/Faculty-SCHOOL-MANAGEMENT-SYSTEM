<?php

namespace App\Http\Controllers;

use App\Models\HeadEvaluation;
use App\Models\EvaluationHead;
use App\Models\User;
use Database\Seeders\HeadToTeacherSeeder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class HeadTeacherController extends Controller
{
    public function create()
{
    $questions = EvaluationHead::all();

    $currentUser = auth()->user();

       $facultyList = User::where('role', 'Faculty')
        ->where('id', '!=', $currentUser->id)
        ->get();

   
    $evaluatedFacultyIds = HeadEvaluation::where('evaluator_id', $currentUser->id)
        ->pluck('evaluatee_id')
        ->toArray();

 $sections = [
            'Instructional Competence' => $questions->where('category', 'INSTRUCTIONAL COMPETENCE'),
            'Professional Growth' => $questions->where('category', 'PROFESSIONAL GROWTH'),
            'Punctuality and Attendance' => $questions->where('category', 'PUNCTUALITY AND ATTENDANCE'),
            'Records Data Management' => $questions->where('category', 'RECORDS DATA MANAGEMENT'),
            'School/Community Programs' => $questions->where('category', 'SCHOOL/COMMUNITY PROGRAMS'),
            'Professional Attitude and Behavior' => $questions->where('category', 'PROFESSIONAL ATTITUDE AND BEHAVIOR'),
            'Plus Factors' => $questions->where('category', 'PLUS FACTOR'),
        ];

        $sectionWeights = [
            'Instructional Competence' => 0.40,
            'Professional Growth' => 0.15,
            'Punctuality and Attendance' => 0.15,
            'Records Data Management' => 0.10,
            'School/Community Programs' => 0.10,
            'Professional Attitude and Behavior' => 0.10,
            'Plus Factors' => 0.01,
        ];

    return view('headtoteachereval', compact('sections', 'facultyList', 'evaluatedFacultyIds','sectionWeights'));
}

public function store(Request $request)
{
    $validated = $request->validate([
        'evaluatee_id'     => 'required|exists:users,id', // faculty being evaluated
        'responses'        => 'required|array',
        'comments'         => 'nullable|string',
        'strengths'        => 'nullable|string',
        'suggestions'      => 'nullable|string',
        'observation_date' => 'required|date',
        'faculty_signature'=> 'nullable|string|max:255',
    ]);

    $evaluation = HeadEvaluation::create([
        'evaluator_id'     => Auth::id(),
        'evaluatee_id'     => $validated['evaluatee_id'],  // ✅ Correct now
        'responses'        => $validated['responses'],
        'comments'         => $validated['comments'] ?? null,
        'strengths'        => $validated['strengths'] ?? null,
        'suggestions'      => $validated['suggestions'] ?? null,
        'observation_date' => $validated['observation_date'],
        'faculty_signature'=> $validated['faculty_signature'] ?? null, // ✅ Safe
    ]);

    $totalScore  = $this->calculateTotalScore($evaluation->responses);
    $descriptive = $this->getDescriptiveRating($totalScore);

    $evaluation->update([
        'total_score'       => $totalScore,
        'descriptive_rating'=> $descriptive,
    ]);

    return redirect()->route('evaluation.headtoteacherresults')
                     ->with('success', 'Evaluation submitted successfully!');
}


     private function calculateTotalScore($responses)
    {
        if (!is_array($responses) || empty($responses)) {
            return 0;
        }

        return array_sum($responses) / count($responses);
    }

    private function getDescriptiveRating($score)
    {
        if ($score >= 9) return 'Outstanding';
        if ($score >= 7) return 'Very Satisfactory';
        if ($score >= 5) return 'Satisfactory';
        if ($score >= 3) return 'Fair';
        return 'Needs Improvement';
    }

public function results()
{
    $user = auth()->user();

    if (!$user) {
        return redirect()->route('login')->with('error', 'Please log in to access your evaluation results.');
    }

    $evaluations = HeadEvaluation::where('evaluatee_id', $user->id)->get();
    $totalResponses = $evaluations->count();

    $sectionResults = [];
    $chartLabels = [];
    $chartData = [];
    $finalScore = 0;
    $plusSum = 0;
    $descriptive = 'Not Rated';

    if ($totalResponses > 0) {
        $questions = EvaluationHead::all();

        $sectionInfo = [
            'Instructional Competence' => ['weight' => 0.40, 'count' => 13],
            'Professional Growth' => ['weight' => 0.15, 'count' => 6],
            'Punctuality and Attendance' => ['weight' => 0.15, 'count' => 2],
            'Records Data Management' => ['weight' => 0.10, 'count' => 3],
            'School/Community Programs' => ['weight' => 0.10, 'count' => 5],
            'Professional Attitude and Behavior' => ['weight' => 0.10, 'count' => 12],
            'Plus Factors' => ['weight' => 1, 'count' => 5],
        ];

        $plusWeights = [
            'Retention Rate' => 0.50,
            'Committee Chairmanship' => 0.25,
            'Involvement in IGP' => 0.25,
            'Professional Coaching' => 0.25,
            'Dedicated Service' => 0.25,
        ];

        foreach ($sectionInfo as $section => $info) {
            $weight = $info['weight'];
            $itemCount = $info['count'];

            $sectionQuestions = $questions->where('category', strtoupper($section));
            if ($section === 'Plus Factors') {
                $sectionQuestions = $questions->where('category', 'PLUS FACTOR');

                $plusTotal = 0;

                foreach ($plusWeights as $label => $qWeight) {
                    $question = $sectionQuestions->first(fn($q) => stripos($q->text, $label) !== false);

                    if ($question) {
                        $sumResponses = 0;
                        foreach ($evaluations as $eval) {
                         
                            $sumResponses += $eval->responses[$question->id] ?? 0;
                        }

                      
                        $plusTotal += $sumResponses;
                    }
                }

              
                $plusSum = min($plusTotal, 1.0);
                $finalScore += $plusSum;

                $sectionResults[$section] = [
                    'sum' => round($plusTotal, 3),
                    'average' => round($plusSum, 3),
                    'weighted' => round($plusSum, 3),
                    'weight' => 1.0,
                    'itemCount' => count($plusWeights),
                ];

            } else {
         
                $sum = 0;
                foreach ($evaluations as $eval) {
                    foreach ($sectionQuestions as $q) {
                        $sum += $eval->responses[$q->id] ?? 0;
                    }
                }

                $average = $itemCount > 0 ? $sum / ($itemCount * $totalResponses) : 0;
                $weightedScore = $average * $weight;
                $finalScore += $weightedScore;

                $sectionResults[$section] = [
                    'sum' => $sum,
                    'average' => round($average, 2),
                    'weighted' => round($weightedScore, 3),
                    'weight' => $weight,
                    'itemCount' => $itemCount,
                ];

                $chartLabels[] = $section;
                $chartData[] = round($average, 2);
            }
        }

        $descriptive = $this->getDescriptiveRating($finalScore);
    }

    return view('evaluation.headtoteacherresults', compact(
        'evaluations',
        'totalResponses',
        'sectionResults',
        'plusSum',
        'finalScore',
        'descriptive',
        'chartLabels',
        'chartData'
    ));
}
}