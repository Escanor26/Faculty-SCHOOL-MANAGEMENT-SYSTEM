<?php 
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Schedule;
use Illuminate\Http\Request;
use App\Models\HeadEvaluation;
use App\Models\Evaluation;
use App\Models\EvaluationSelf;
use App\Models\Bulletin;
use App\Services\AIAnalyticsService; 

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }
        
        $schedules = Schedule::where('user_id', $user->id)->get();
        $bulletins = Bulletin::latest()->take(10)->get();
        
        $averageHead = $this->calculateWeightedAverage($user->id, HeadEvaluation::class, \App\Models\EvaluationHead::all());
        $averageSelf = $this->calculateWeightedAverage($user->id, EvaluationSelf::class, \App\Models\SelfEvaluationQuestion::all());
        $averagePeer = $this->calculateWeightedAverage($user->id, Evaluation::class, \App\Models\EvaluationQuestion::all());

        $aiService = new AIAnalyticsService();

        // ✅ Load all questions
        $headQuestions = \App\Models\EvaluationHead::all();
        $selfQuestions = \App\Models\SelfEvaluationQuestion::all();
        $peerQuestions = \App\Models\EvaluationQuestion::all();

        // ✅ Load all evaluations
        $headEvaluations = HeadEvaluation::where('evaluatee_id', $user->id)->get();
        $selfEvaluations = EvaluationSelf::where('evaluatee_id', $user->id)->get();
        $peerEvaluations = Evaluation::where('evaluatee_id', $user->id)->get();

        // ✅ Section scores per source
        $headSectionScores = $this->calculateSectionScores($headEvaluations, $headQuestions);
        $selfSectionScores = $this->calculateSectionScores($selfEvaluations, $selfQuestions);
        $peerSectionScores = $this->calculateSectionScores($peerEvaluations, $peerQuestions);

        // ✅ Combine all (average across head, peer, self)
       $allScores = collect([$headSectionScores, $peerSectionScores, $selfSectionScores])
    ->filter(fn($scores) => !empty($scores))
    ->reduce(function ($carry, $scores) {
        foreach ($scores as $section => $value) {
            $carry[$section][] = $value;
        }
        return $carry;
    }, []);

// ✅ Fix: Convert $allScores into a collection before using map()
$allScores = collect($allScores)
    ->map(fn($values) => round(collect($values)->avg(), 2))
    ->toArray();


        // ✅ Fill missing keys with zeros (for consistency)
        $defaultSections = [
            'INSTRUCTIONAL COMPETENCE' => 0,
            'PROFESSIONAL GROWTH' => 0,
            'PUNCTUALITY AND ATTENDANCE' => 0,
            'RECORDS DATA MANAGEMENT' => 0,
            'SCHOOL/COMMUNITY PROGRAMS' => 0,
            'PROFESSIONAL ATTITUDE AND BEHAVIOR' => 0,
            'PLUS FACTOR' => 0,
        ];

        $finalSectionScores = array_merge($defaultSections, $allScores);

        // ✅ AI Recommendations per evaluator
        $recommendations = [
            'head' => $aiService->generateAdvancedRecommendations($headSectionScores),
            'self' => $aiService->generateAdvancedRecommendations($selfSectionScores),
            'peer' => $aiService->generateAdvancedRecommendations($peerSectionScores),
        ];

        // ✅ Activity logs
        $activityDates = [];
        $activityCounts = [];
        try {
            $activityLogsPerDay = \Spatie\Activitylog\Models\Activity::selectRaw('DATE(created_at) as date, COUNT(*) as count')
                ->groupBy('date')
                ->orderBy('date')
                ->get();
            $activityDates = $activityLogsPerDay->pluck('date')->toArray();
            $activityCounts = $activityLogsPerDay->pluck('count')->toArray();
        } catch (\Exception $e) {}

        // ✅ Faculty/Admin counts
        $facultyCount = DB::table('users')
            ->where('role', 'Faculty')
            ->where('status', '!=', 'Resign')
            ->count();

        $adminCount = DB::table('users')
            ->where('role', 'Admin')
            ->count();

        if (in_array($user->role, ['Super Admin', 'Admin', 'Secretary', 'Supervisor'])) {
            $IM = DB::table('users')
                ->where('role', 'Faculty')
                ->where('department', 'BSIT Information Management')
                ->where('status', '!=', 'Resign')
                ->count();

            $IS = DB::table('users')
                ->where('role', 'Faculty')
                ->where('department', 'BSIT Information Security')
                ->where('status', '!=', 'Resign')
                ->count();

            $NA = DB::table('users')
                ->where('role', 'Faculty')
                ->where('department', 'BSIT Network Administrator')
                ->where('status', '!=', 'Resign')
                ->count();
        } else {
            $IM = $IS = $NA = 0;
        }

        // ✅ Pass $finalSectionScores to Blade
        return view('dashboard', compact(
            'schedules',
            'bulletins',
            'averageHead',
            'averageSelf',
            'averagePeer',
            'recommendations',
            'IM',
            'IS',
            'NA',
            'activityDates',
            'activityCounts',
            'facultyCount',
            'adminCount',
            'headSectionScores',
            'peerSectionScores',
            'selfSectionScores',
              'finalSectionScores'
        ));
    }

    private function calculateWeightedAverage($userId, $evaluationModel, $questions)
    {
        $evaluations = $evaluationModel::where('evaluatee_id', $userId)->get();
        if ($evaluations->isEmpty()) return 0;

        $sectionInfo = [
            'Instructional Competence' => ['weight' => 0.40, 'count' => 13],
            'Professional Growth' => ['weight' => 0.15, 'count' => 6],
            'Punctuality and Attendance' => ['weight' => 0.15, 'count' => 2],
            'Records Data Management' => ['weight' => 0.10, 'count' => 3],
            'School/Community Programs' => ['weight' => 0.10, 'count' => 5],
            'Professional Attitude and Behavior' => ['weight' => 0.10, 'count' => 12],
            'Plus Factors' => ['weight' => 1, 'count' => 5],
        ];

        $totalPerEvaluator = [];
        $totalPlusScores = 0;

        foreach ($evaluations as $eval) {
            $responses = is_array($eval->responses) ? $eval->responses : json_decode($eval->responses, true);
            $evaluatorScore = 0;

            // Plus Factors
            $plusQuestions = $questions->where('category', 'PLUS FACTOR');
            $evaluatorPlusScore = 0;
            foreach ($plusQuestions as $q) {
                $evaluatorPlusScore += $responses[$q->id] ?? 0;
            }
            $evaluatorPlusScore = min($evaluatorPlusScore, 1);
            $totalPlusScores += $evaluatorPlusScore;
            $evaluatorScore += $evaluatorPlusScore;

            // Other sections
            foreach ($sectionInfo as $section => $info) {
                if ($section === 'Plus Factors') continue;
                $weight = $info['weight'];
                $itemCount = $info['count'];
                $sectionQuestions = $questions->where('category', strtoupper($section));

                $sum = 0;
                foreach ($sectionQuestions as $q) {
                    $sum += $responses[$q->id] ?? 0;
                }
                $average = $itemCount > 0 ? $sum / $itemCount : 0;
                $evaluatorScore += $average * $weight;
            }

            $totalPerEvaluator[] = $evaluatorScore;
        }

        return round(array_sum($totalPerEvaluator) / count($evaluations), 2);
    }

    private function calculateSectionScores($evaluations, $questions)
    {
        if ($evaluations->isEmpty()) return [];

        $sectionWeights = [
            'INSTRUCTIONAL COMPETENCE' => 0.40,
            'PROFESSIONAL GROWTH' => 0.15,
            'PUNCTUALITY AND ATTENDANCE' => 0.15,
            'RECORDS DATA MANAGEMENT' => 0.10,
            'SCHOOL/COMMUNITY PROGRAMS' => 0.10,
            'PROFESSIONAL ATTITUDE AND BEHAVIOR' => 0.10,
        ];

        $sectionScores = [];
        $totalPlusScores = 0;

        foreach ($evaluations as $eval) {
            $responses = is_array($eval->responses) ? $eval->responses : json_decode($eval->responses, true);
            $plusQuestions = $questions->where('category', 'PLUS FACTOR');
            $evaluatorPlus = 0;
            foreach ($plusQuestions as $q) {
                $evaluatorPlus += $responses[$q->id] ?? 0;
            }
            $totalPlusScores += min($evaluatorPlus, 1);

            foreach ($sectionWeights as $category => $weight) {
                $sectionQuestions = $questions->where('category', $category);
                $sum = 0;
                foreach ($sectionQuestions as $q) {
                    $sum += $responses[$q->id] ?? 0;
                }
                $sectionScores[$category]['sum'] = ($sectionScores[$category]['sum'] ?? 0) + $sum;
            }
        }

        foreach ($sectionWeights as $category => $weight) {
            $itemCount = $questions->where('category', $category)->count();
            $sectionScores[$category] = round($itemCount > 0 ? $sectionScores[$category]['sum'] / ($itemCount * $evaluations->count()) : 0, 4);
        }

        $sectionScores['PLUS FACTOR'] = round($totalPlusScores / $evaluations->count(), 4);

        return $sectionScores;
    }
}
