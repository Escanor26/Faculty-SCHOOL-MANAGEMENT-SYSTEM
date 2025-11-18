<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Student;
use App\Exports\UsersExport;
use App\Imports\StudentsImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Get API students
        $apiStudents = app(\App\Http\Controllers\Api\StudentApiController::class)->fetchStudents();

        // Get schedules with teacher info, skip unassigned
        $schedules = Schedule::with('user')
            ->whereNotNull('user_id');

        if (!in_array($user->role, ['Admin', 'Super Admin', 'Secretary'])) {
            $schedules->where('user_id', $user->id);
        }

        $schedules = $schedules->get();

        // Get local student records keyed by student_id|schedule_id
        $localStudents = Student::all()->keyBy(function ($s) {
            return ($s->student_id ?? '') . '|' . ($s->schedule_id ?? '');
        });

        $students = collect();

        foreach ($schedules as $schedule) {
            $studentsInSection = $apiStudents->filter(function ($student) use ($schedule) {
                return isset($student['section']) && $student['section'] == $schedule->Section;
            });

            foreach ($studentsInSection as $student) {
                $studentId = $student['student_number'] ?? $student['id'] ?? null;
                $localData = null;
                if ($schedule && $schedule->id) {
                    $localKey = $studentId . '|' . $schedule->id;
                    $localData = $localStudents->get($localKey);
                }

                if ($localData) {
                    $students->push((object)[
                        'id' => $localData->id,
                        'student_id' => $localData->student_id,
                        'original_id' => $studentId,
                        'fullname' => $localData->fullname,
                        'status' => $localData->status,
                        'preliminaries' => $localData->preliminaries,
                        'midterms' => $localData->midterms,
                        'finals' => $localData->finals,
                        'final_grade' => $localData->final_grade,
                        'section' => $schedule->Section,
                        'subject' => $schedule->Subject,
                        'teacher_name' => $schedule->user->name,
                        'schedule_id' => $schedule->id,
                        'has_local_data' => true
                    ]);
                } else {
                    $students->push((object)[
                        'id' => null,
                        'student_id' => $studentId,
                        'original_id' => $studentId,
                        'fullname' => $student['fullname'] ?? $student['name'] ?? '',
                        'status' => $student['status'] ?? 'Active',
                        'preliminaries' => $student['preliminaries'] ?? null,
                        'midterms' => $student['midterms'] ?? null,
                        'finals' => $student['finals'] ?? null,
                        'final_grade' => $student['final_grade'] ?? null,
                        'section' => $schedule->Section,
                        'subject' => $schedule->Subject,
                        'teacher_name' => $schedule->user->name,
                        'schedule_id' => $schedule->id,
                        'has_local_data' => false
                    ]);
                }
            }
        }

        // Add local-only students not in API
        foreach ($localStudents as $localStudent) {
            $existsInStudents = $students->contains(function ($item) use ($localStudent) {
                return $item->student_id === $localStudent->student_id &&
                       $item->schedule_id === $localStudent->schedule_id;
            });

            if (!$existsInStudents) {
                $schedule = $schedules->firstWhere('id', $localStudent->schedule_id);
                if ($schedule) {
                    $students->push((object)[
                        'id' => $localStudent->id,
                        'student_id' => $localStudent->student_id,
                        'original_id' => $localStudent->student_id,
                        'fullname' => $localStudent->fullname,
                        'status' => $localStudent->status,
                        'preliminaries' => $localStudent->preliminaries,
                        'midterms' => $localStudent->midterms,
                        'finals' => $localStudent->finals,
                        'final_grade' => $localStudent->final_grade,
                        'section' => $schedule->Section,
                        'subject' => $schedule->Subject,
                        'teacher_name' => $schedule->user->name,
                        'schedule_id' => $schedule->id,
                        'has_local_data' => true
                    ]);
                }
            }
        }

        // If faculty, filter by their schedule IDs
        if ($user->role === 'Faculty') {
            $facultyScheduleIds = $schedules->where('user_id', $user->id)->pluck('id')->toArray();
            $students = $students->filter(function ($item) use ($facultyScheduleIds) {
                return isset($item->schedule_id) && in_array($item->schedule_id, $facultyScheduleIds);
            });
        }

        // Group by section + subject + teacher to prevent merging same sections with different subjects/teachers
        $students = $students->map(function ($item) {
            $item->group_key = $item->section . '|' . $item->subject . '|' . $item->teacher_name;
            return $item;
        });

        return view('student', compact('students'));
    }

    public function create()
    {
        $schedules = Schedule::all();
        return view('students.create', compact('schedules'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'schedule_id' => 'required|exists:schedules,id',
            'student_id' => 'required',
            'fullname' => 'required'
        ]);

        Student::create($request->all());
        return redirect()->route('student')->with('success', 'Added successfully.');
    }

    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, $studentId)
    {
        // Add logging to see what's coming in
        \Log::info('Update request received', [
            'studentId' => $studentId,
            'request_data' => $request->all()
        ]);

        // Require schedule_id so updates are scoped to a schedule
        $request->validate([
            'schedule_id' => 'required|exists:schedules,id',
            'status' => 'nullable|string',
            'preliminaries' => 'nullable|numeric|between:0,100',
            'midterms' => 'nullable|numeric|between:0,100',
            'finals' => 'nullable|numeric|between:0,100',
            'final_grade' => 'nullable|numeric|between:0,100',
        ]);

        $requestScheduleId = $request->input('schedule_id');

        // Find existing student record scoped to student_id + schedule_id
        $student = Student::where('student_id', $studentId)
                    ->where('schedule_id', $requestScheduleId)
                    ->first();

        if (!$student) {
            // Get student info from API for creating new record
            $apiStudents = app(\App\Http\Controllers\Api\StudentApiController::class)->fetchStudents();
            $apiStudent = collect($apiStudents)->firstWhere('student_number', $studentId)
                         ?? collect($apiStudents)->firstWhere('id', $studentId);

            if (!$apiStudent) {
                \Log::error('Student not found in API', ['studentId' => $studentId]);
                return redirect()->route('student')->with('error', 'Student not found.');
            }

            // Create a new student record scoped to the requested schedule
            $student = new Student();
            $student->student_id = $studentId;
            $student->fullname = $apiStudent['fullname'] ?? $apiStudent['name'] ?? '';
            $student->schedule_id = $requestScheduleId;
        }

        // Update the data
        // Enforce Drop Out rules:
        // - If the existing record already has status 'Drop Out', only allow updating the status field.
        // - If the incoming request sets status to 'Drop Out', do not accept any grade inputs (ignore them).
        $requestedStatus = $request->input('status');
        $currentStatus = $student->status ?? null;

        // If the student is already marked as Drop Out -> only allow status change
        if ($currentStatus === 'Drop Out') {
            if ($request->filled('status')) {
                $student->status = $request->status;
                $student->save();
                \Log::info('Drop Out student status updated (grades ignored)', ['studentId' => $studentId, 'status' => $request->status]);
                return redirect()->route('student')->with('success', 'Student status updated successfully.');
            }

            // No status provided — nothing else allowed
            return redirect()->route('student')->with('error', 'Cannot update grades because the student has dropped out.');
        }

        // If the incoming update is marking the student as Drop Out, only set the status and ignore grade inputs
        if ($requestedStatus === 'Drop Out') {
            $student->status = 'Drop Out';
        } else {
            // Normal update flow: accept status and grades
            if ($request->filled('status')) {
                $student->status = $request->status;
            }
            if ($request->filled('preliminaries')) {
                $student->preliminaries = $request->preliminaries;
            }
            if ($request->filled('midterms')) {
                $student->midterms = $request->midterms;
            }
            if ($request->filled('finals')) {
                $student->finals = $request->finals;
            }
            if ($request->filled('final_grade')) {
                $student->final_grade = $request->final_grade;
            }
        }

        $student->save();

        \Log::info('Student updated successfully', ['student' => $student]);

        return redirect()->route('student')->with('success', 'Student information updated successfully.');
    }
    
    private function computeFinalGrade($preliminaries, $midterms, $finals)
    {
        $preliminaries = floatval($preliminaries ?? 0);
        $midterms = floatval($midterms ?? 0);
        $finals = floatval($finals ?? 0);

        // Use the same calculation as in your frontend (30%, 30%, 40%)
        return round(($preliminaries * 0.30) + ($midterms * 0.30) + ($finals * 0.40), 2);
    }    
    
    public function indexsort(Request $request)
    {
        $sort = $request->get('sort', 'student_id');
        $direction = $request->get('direction', 'asc');

        $students = Student::orderBy($sort, $direction)->get();
        return view('student', compact('students', 'sort', 'direction'));
    }

    public function refresh()
    {
        return redirect()->route('student')->with('success', 'Student data refreshed successfully.');
    }
}





