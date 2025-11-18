<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Schedule;
use App\Models\Attendance;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class AttendanceController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Fetch students from API
        $apiStudents = app(\App\Http\Controllers\Api\StudentApiController::class)->fetchStudents();

        // Get schedules with teachers
        $schedulesQuery = Schedule::with('user');
        if ($user->role === 'Faculty') {
            $schedulesQuery->where('user_id', $user->id);
        }
        $schedules = $schedulesQuery->get();

        // Get local student records and key them by student+schedule
        $localStudentsQuery = Student::with('schedule');
        if ($user->role === 'Faculty') {
            $localStudentsQuery->whereHas('schedule', function($query) use ($user) {
                $query->where('user_id', $user->id);
            });
        }
        $localStudents = $localStudentsQuery->get()->keyBy(function ($s) {
            return ($s->student_id ?? '') . '|' . ($s->schedule_id ?? '');
        });

        // Combine API and local data
        $students = collect();
        foreach ($schedules as $schedule) {
            $sectionStudents = collect($apiStudents)->filter(function ($student) use ($schedule) {
                return ($student['section'] ?? '') === $schedule->Section;
            });

            foreach ($sectionStudents as $apiStudent) {
                $studentId = $apiStudent['student_number'] ?? $apiStudent['id'];
                $localKey = $studentId . '|' . $schedule->id;
                $localStudent = $localStudents->get($localKey);

                // Only include if we have a local record or if it's active
                if ($localStudent || ($apiStudent['status'] ?? '') !== 'Inactive') {
                    // If we have a local record, create or update it
                    if (!$localStudent) {
                        $localStudent = Student::create([
                            'student_id' => $studentId,
                            'fullname' => $apiStudent['fullname'] ?? $apiStudent['name'] ?? '',
                            'schedule_id' => $schedule->id,
                            'status' => $apiStudent['status'] ?? 'Active'
                        ]);
                    }
                    $students->push($localStudent);
                }
            }
        }

        // Get attendance records
        $attendanceRecords = [];
        if ($students->count() > 0) {
            $studentIds = $students->pluck('id')->filter()->toArray();
            if (!empty($studentIds)) {
                $attendances = Attendance::whereIn('student_id', $studentIds)->get();
                foreach ($attendances as $attendance) {
                    $attendanceRecords[$attendance->student_id][$attendance->week] = $attendance->is_present;
                }
            }
        }

        return view('attendance', compact('students', 'schedules', 'attendanceRecords'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'week' => 'required|integer|min:1|max:18',
            'is_present' => 'required|boolean'
        ]);

        try {
            // Check if user has permission to update this student's attendance
            $student = Student::findOrFail($request->student_id);
            
            if (auth()->user()->role === 'Faculty') {
                $schedule = $student->schedule;
                if ($schedule->user_id !== auth()->id()) {
                    return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
                }
            }

            // Update or create attendance record
            Attendance::updateOrCreate(
                [
                    'student_id' => $request->student_id,
                    'week' => $request->week
                ],
                [
                    'is_present' => $request->is_present,
                    'updated_by' => auth()->id()
                ]
            );

            return response()->json([
                'success' => true,
                'message' => 'Attendance updated successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating attendance: ' . $e->getMessage()
            ], 500);
        }
    }

    public function refresh()
    {
        return redirect()->route('attendance')->with('success', 'Attendance data refreshed successfully.');
    }

    public function bulkUpdate(Request $request)
    {
        $request->validate([
            'section_id' => 'required|string',
            'week' => 'required|integer|min:1|max:18',
            'action' => 'required|in:present,absent'
        ]);

        try {
            $scheduleId = str_replace('section_', '', $request->section_id);
            $schedule = Schedule::findOrFail($scheduleId);
            
            // Check permission
            if (auth()->user()->role === 'Faculty' && $schedule->user_id !== auth()->id()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
            }

            $students = Student::where('schedule_id', $scheduleId)
                              ->where('status', 'Active')
                              ->get();

            $isPresent = $request->action === 'present';

            foreach ($students as $student) {
                Attendance::updateOrCreate(
                    [
                        'student_id' => $student->id,
                        'week' => $request->week
                    ],
                    [
                        'is_present' => $isPresent,
                        'updated_by' => auth()->id()
                    ]
                );
            }

            return response()->json([
                'success' => true,
                'message' => 'Bulk attendance update completed'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating bulk attendance: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getAttendanceStats(Request $request)
    {
        $scheduleId = $request->get('schedule_id');
        
        try {
            $students = Student::where('schedule_id', $scheduleId)
                              ->where('status', 'Active')
                              ->get();

            $stats = [
                'total_students' => $students->count(),
                'weekly_stats' => [],
                'student_stats' => []
            ];

            // Calculate weekly attendance rates
            for ($week = 1; $week <= 18; $week++) {
                $presentCount = Attendance::whereIn('student_id', $students->pluck('id'))
                                        ->where('week', $week)
                                        ->where('is_present', true)
                                        ->count();
                
                $stats['weekly_stats'][$week] = [
                    'present' => $presentCount,
                    'absent' => $students->count() - $presentCount,
                    'rate' => $students->count() > 0 ? round(($presentCount / $students->count()) * 100) : 0
                ];
            }

            // Calculate individual student attendance rates
            foreach ($students as $student) {
                $presentCount = Attendance::where('student_id', $student->id)
                                        ->where('is_present', true)
                                        ->count();
                
                $stats['student_stats'][$student->id] = [
                    'student_id' => $student->student_id,
                    'fullname' => $student->fullname,
                    'present_days' => $presentCount,
                    'absent_days' => 18 - $presentCount,
                    'attendance_rate' => round(($presentCount / 18) * 100)
                ];
            }

            return response()->json(['success' => true, 'stats' => $stats]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error calculating stats: ' . $e->getMessage()
            ], 500);
        }
    }

    public function markStudentAttendance(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'action' => 'required|in:all_present,all_absent'
        ]);

        try {
            $student = Student::findOrFail($request->student_id);
            
            // Check permission
            if (auth()->user()->role === 'Faculty') {
                $schedule = $student->schedule;
                if ($schedule->user_id !== auth()->id()) {
                    return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
                }
            }

            $isPresent = $request->action === 'all_present';

            // Update all weeks for this student
            for ($week = 1; $week <= 18; $week++) {
                Attendance::updateOrCreate(
                    [
                        'student_id' => $student->id,
                        'week' => $week
                    ],
                    [
                        'is_present' => $isPresent,
                        'updated_by' => auth()->id()
                    ]
                );
            }

            return response()->json([
                'success' => true,
                'message' => 'Student attendance updated for all weeks'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating student attendance: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getStudentAttendance(Request $request)
    {
        $studentId = $request->get('student_id');
        
        try {
            $attendances = Attendance::where('student_id', $studentId)
                                   ->orderBy('week')
                                   ->get()
                                   ->keyBy('week');
            
            $attendanceData = [];
            for ($week = 1; $week <= 18; $week++) {
                $attendanceData[$week] = isset($attendances[$week]) ? $attendances[$week]->is_present : false;
            }

            return response()->json([
                'success' => true,
                'attendance' => $attendanceData
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching attendance: ' . $e->getMessage()
            ], 500);
        }
    }
}