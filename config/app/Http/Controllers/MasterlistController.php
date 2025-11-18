<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Schedule;
use App\Exports\StudentsBySectionExport;
use Illuminate\Http\Request;

class MasterlistController extends Controller
{
    public function index()
    {
        $currentUser = auth()->user();

        // Get API students
        $apiStudents = app(\App\Http\Controllers\Api\StudentApiController::class)->fetchStudents();

        // Get schedules with teacher info, skip unassigned
        $schedules = Schedule::with('user')
            ->whereNotNull('user_id');

        if (!in_array($currentUser->role, ['Admin', 'Super Admin', 'Secretary'])) {
            $schedules->where('user_id', $currentUser->id);
        }

        $schedules = $schedules->get();

        // Get local student records keyed by student_id|schedule_id
        // This ensures same student in different schedules won't share data
        $localStudents = Student::all()->keyBy(function ($s) {
            return ($s->student_id ?? '') . '|' . ($s->schedule_id ?? '');
        });

        $masterlists = collect();

        foreach ($schedules as $schedule) {
            $studentsInSection = $apiStudents->filter(function ($student) use ($schedule) {
                return isset($student['section']) && $student['section'] == $schedule->Section;
            });

            foreach ($studentsInSection as $student) {
                $studentId = $student['student_number'] ?? $student['id'] ?? null;
                
                // Only use local data when we have a resolved schedule id
                $localData = null;
                if ($schedule && $schedule->id) {
                    $localKey = $studentId . '|' . $schedule->id;
                    $localData = $localStudents->get($localKey);
                }

                if ($localData) {
                    $masterlists->push((object)[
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
                    $masterlists->push((object)[
                        'id' => null,
                        'student_id' => $studentId,
                        'original_id' => $studentId,
                        'fullname' => $student['fullname'] 
                                    ?? $student['name'] 
                                    ?? trim(($student['first_name'] ?? '') . ' ' . ($student['last_name'] ?? '')) 
                                    ?? null,
                        'status' => $student['status'] ?? 'Active',
                        'preliminaries' => null,
                        'midterms' => null,
                        'finals' => null,
                        'final_grade' => null,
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
            // Check if this student+schedule combo exists in masterlist
            $existsInMasterlist = $masterlists->contains(function ($item) use ($localStudent) {
                return $item->student_id === $localStudent->student_id &&
                       $item->schedule_id === $localStudent->schedule_id;
            });

            if (!$existsInMasterlist) {
                // Get schedule info for this local student
                $schedule = $schedules->firstWhere('id', $localStudent->schedule_id);
                
                if ($schedule) {
                    $masterlists->push((object)[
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
                        'schedule_id' => $localStudent->schedule_id,
                        'has_local_data' => true
                    ]);
                }
            }
        }

        // If faculty, filter by their schedule IDs
        if ($currentUser->role === 'Faculty') {
            $facultyScheduleIds = $schedules->where('user_id', $currentUser->id)->pluck('id')->toArray();
            $masterlists = $masterlists->filter(function ($item) use ($facultyScheduleIds) {
                return isset($item->schedule_id) && in_array($item->schedule_id, $facultyScheduleIds);
            });
        }

        // Group by section + subject + teacher to prevent merging same sections with different subjects/teachers
        $masterlists = $masterlists->map(function ($item) {
            $item->group_key = $item->section . '|' . $item->subject . '|' . $item->teacher_name;
            return $item;
        });

        $teachers = $masterlists->pluck('teacher_name')->unique()->sort()->values();
        $sections = $masterlists->pluck('section')->unique()->sort()->values();
        $subjects = $masterlists->pluck('subject')->unique()->sort()->values();

        return view('masterlist', compact('masterlists', 'teachers', 'sections', 'subjects'));
    }

    public function exportSection()
    {
        try {
            if (in_array(auth()->user()->role, ['Admin', 'Super Admin', 'Secretary'])) {
                $export = new StudentsBySectionExport();
                $tempFile = $export->exportAllSections();
                $filename = 'All_Teachers_Sections_Masterlist_' . date('Y-m-d_H-i-s') . '.docx';
            } else {
                $export = new StudentsBySectionExport();
                $tempFile = $export->exportFacultySections(auth()->user()->name);
                $filename = 'My_Sections_Masterlist_' . date('Y-m-d_H-i-s') . '.docx';
            }
            
            return response()->download($tempFile, $filename)->deleteFileAfterSend(true);
            
        } catch (\Exception $e) {
            return back()->with('error', 'Error exporting sections: ' . $e->getMessage());
        }
    }

    public function exportTeacher(Request $request)
    {
        $teacherName = $request->get('teacher');
        
        if (!$teacherName) {
            return back()->with('error', 'Teacher parameter is required.');
        }
        
        if (!in_array(auth()->user()->role, ['Admin', 'Super Admin', 'Secretary'])) {
            return back()->with('error', 'Unauthorized access.');
        }
        
        try {
            $export = new StudentsBySectionExport();
            $tempFile = $export->exportByTeacher($teacherName);
            $filename = 'Teacher_' . str_replace(' ', '_', $teacherName) . '_Masterlist_' . date('Y-m-d_H-i-s') . '.docx';
            
            return response()->download($tempFile, $filename)->deleteFileAfterSend(true);
            
        } catch (\Exception $e) {
            return back()->with('error', 'Error exporting teacher data: ' . $e->getMessage());
        }
    }

    public function exportSectionSpecific(Request $request)
    {
        $teacherName = $request->get('teacher');
        $sectionName = $request->get('section');
        $subjectName = $request->get('subject');
        
        if (!$sectionName || !$subjectName) {
            return back()->with('error', 'Section and Subject parameters are required.');
        }
        
        if (!in_array(auth()->user()->role, ['Admin', 'Super Admin', 'Secretary'])) {
            if ($teacherName && $teacherName !== auth()->user()->name) {
                return back()->with('error', 'Unauthorized access.');
            }
            $teacherName = auth()->user()->name; 
        }
        
        try {
            // Get API students
            $apiStudents = app(\App\Http\Controllers\Api\StudentApiController::class)->fetchStudents();

            // Get the specific schedule
            $schedule = Schedule::with('user')
                ->where('Section', $sectionName)
                ->where('Subject', $subjectName)
                ->whereHas('user', function($query) use ($teacherName) {
                    $query->where('name', $teacherName);
                })
                ->first();

            if (!$schedule) {
                return back()->with('error', 'Section and subject combination not found.');
            }

            // Get local students for this specific schedule
            $localStudents = Student::where('schedule_id', $schedule->id)->get()
                ->keyBy('student_id');

            // Filter API students for this section
            $sectionStudents = collect($apiStudents)->filter(function ($student) use ($sectionName) {
                return isset($student['section']) && $student['section'] == $sectionName;
            });

            $masterlists = collect();

            // Process students in this section/subject
            foreach ($sectionStudents as $student) {
                $studentId = $student['student_number'] ?? $student['id'] ?? null;
                $localStudent = $localStudents->get($studentId);

                if ($localStudent) {
                    // Use local data if available
                    $masterlists->push([
                        'student_id' => $localStudent->student_id,
                        'fullname' => $localStudent->fullname,
                        'status' => $localStudent->status,
                    ]);
                } else {
                    // Use API data if no local record
                    $masterlists->push([
                        'student_id' => $studentId,
                        'fullname' => $student['fullname'] ?? $student['name'] ?? 
                                    trim(($student['first_name'] ?? '') . ' ' . ($student['last_name'] ?? '')),
                        'status' => $student['status'] ?? 'Active',
                    ]);
                }
            }

            // Add local-only students that might not be in API
            foreach ($localStudents as $localStudent) {
                if (!$masterlists->contains('student_id', $localStudent->student_id)) {
                    $masterlists->push([
                        'student_id' => $localStudent->student_id,
                        'fullname' => $localStudent->fullname,
                        'status' => $localStudent->status,
                    ]);
                }
            }

            if ($masterlists->isEmpty()) {
                return back()->with('error', 'No students found in this section and subject.');
            }

            $filename = 'Student_Masterlist';
            if ($teacherName) {
                $filename .= '_' . str_replace(' ', '_', $teacherName);
            }
            $filename .= '_Section_' . str_replace(' ', '_', $sectionName);
            $filename .= '_' . str_replace(' ', '_', $subjectName);
            $filename .= '_' . date('Y-m-d_H-i-s') . '.docx';

            // Create and configure PHPWord object (formatted to match the requested print layout)
            $phpWord = new \PhpOffice\PhpWord\PhpWord();
            $sectionStyle = ['orientation' => 'portrait'];
            $section = $phpWord->addSection($sectionStyle);

            // Title - centered, uppercase like the provided screenshot
            $titleFont = ['bold' => true, 'size' => 18];
            $titleParagraph = ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER, 'spaceAfter' => 200];
            $section->addText(strtoupper('Student Master List'), $titleFont, $titleParagraph);

            // Header info (Instructor, Section, Total Students, Generated on)
            $totalStudents = $masterlists->count();
            $generatedOn = date('F d, Y h:i A');

            // Left aligned block with small spacing
            $labelFont = ['bold' => true, 'size' => 11];
            $valueFont = ['size' => 11];

            $section->addTextBreak(1);
            
            // Subject header in blue with student count (matches screenshot)
            $subjectFont = ['bold' => true, 'size' => 14, 'color' => '2B6CB0'];
            $section->addText('Subject: ' . $subjectName, $subjectFont);
            $section->addText('Students: ' . $totalStudents, ['size' => 11]);
            $section->addTextBreak(1);

            $section->addText('Instructor: ', $labelFont);
            $section->addText($teacherName, $valueFont);

            // Section (emphasized)
            $section->addText('Section: ', $labelFont);
            $section->addText($sectionName, array_merge($valueFont, ['bold' => true, 'color' => '2B6CB0']));

            $section->addText('Generated on: ' . $generatedOn, ['italic' => true, 'size' => 10]);
            $section->addTextBreak(1);

            // Create table with headers
            $table = $section->addTable([
                'borderSize' => 6,
                'borderColor' => '000000',
                'cellMargin' => 80
            ]);

            $table->addRow();
            $table->addCell(800)->addText('No.', ['bold' => true]);
            $table->addCell(2000)->addText('Student ID', ['bold' => true]);
            $table->addCell(5000)->addText('Full Name', ['bold' => true]);
            $table->addCell(2000)->addText('Status', ['bold' => true]);

            // Add student rows with colored status text
            foreach ($masterlists->sortBy('fullname')->values() as $index => $student) {
                $table->addRow();
                $table->addCell(800)->addText((string)($index + 1));
                $table->addCell(2000)->addText($student['student_id']);
                $table->addCell(5000)->addText($student['fullname']);

                $statusCell = $table->addCell(2000);
                $statusStyle = ['bold' => true];
                switch ($student['status']) {
                    case 'Active':
                        $statusStyle['color'] = '008000'; // green
                        break;
                    case 'Drop Out':
                        $statusStyle['color'] = 'FF0000'; // red
                        break;
                    case 'Inactive':
                        $statusStyle['color'] = 'FFA500'; // orange
                        break;
                    default:
                        // fallback
                        $statusStyle['color'] = '000000';
                }
                $statusCell->addText($student['status'], $statusStyle);
            }

            // Save to temp file
            $tempFile = tempnam(sys_get_temp_dir(), 'phpword');
            $objWriter = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'Word2007');
            $objWriter->save($tempFile);

            return response()->download($tempFile, $filename)->deleteFileAfterSend(true);
            
        } catch (\Exception $e) {
            return back()->with('error', 'Error exporting section: ' . $e->getMessage());
        }
    }

    private function getMasterlistQuery()
    {
        return Student::select(
            'students.student_id',
            'students.fullname',
            'students.status',
            'students.preliminaries',
            'students.midterms',
            'students.finals',
            'students.final_grade',
            'schedules.Section as section',
            'schedules.Subject as subject',
            'users.name as teacher_name'
        )
        ->join('schedules', 'students.schedule_id', '=', 'schedules.id')
        ->join('users', 'schedules.user_id', '=', 'users.id');
    }

    public function refresh()
    {
        return redirect()->route('masterlist')->with('success', 'Masterlist data refreshed successfully.');
    }

    public function store(Request $request)
    {
        $request->validate([
            'schedule_id' => 'required|exists:schedules,id',
            'student_id'  => [
                'required',
                'string',
                'max:50'
            ],
            'fullname'    => 'required|string|max:255',
            'status'      => 'nullable|in:Active,Inactive'
        ], [
            'schedule_id.required' => 'Please select a section and subject.',
            'schedule_id.exists' => 'The selected section/subject is invalid.',
            'fullname.required' => 'Student full name is required.'
        ]);

        try {
            $schedule = Schedule::findOrFail($request->schedule_id);
            $role = auth()->user()->role;

            if (!in_array($role, ['Admin', 'Super Admin', 'Secretary']) && $schedule->user_id !== auth()->id()) {
                return back()->with('error', 'Unauthorized: You can only add students to your own sections.');
            }

            // Check if student already exists in this specific schedule
            $existingStudent = Student::where('schedule_id', $request->schedule_id)
                                    ->where('student_id', $request->student_id)
                                    ->first();
            
            if ($existingStudent) {
                return back()->with('error', 'This student is already enrolled in the selected section/subject.');
            }

            Student::create([
                'schedule_id' => $request->schedule_id,
                'student_id'  => strtoupper(trim($request->student_id)), 
                'fullname'    => ucwords(strtolower(trim($request->fullname))),
                'status'      => $request->status ?? 'Active'
            ]);

            return redirect()->route('masterlist')->with('success', 'Student has been successfully added to the masterlist.');

        } catch (\Exception $e) {
            return back()->with('error', 'Error adding student: ' . $e->getMessage());
        }
    }

    public function search(Request $request)
    {
        $currentUser = auth()->user();

        $apiStudents = app(\App\Http\Controllers\Api\StudentApiController::class)->fetchStudents();

        $schedules = Schedule::with('user')
            ->whereNotNull('user_id');

        if (!in_array($currentUser->role, ['Admin', 'Super Admin', 'Secretary'])) {
            $schedules->where('user_id', $currentUser->id);
        }

        $schedules = $schedules->get();

        $teacherFilter = $request->input('teacher');
        $sectionFilter = $request->input('section');

        if (!empty($teacherFilter)) {
            $schedules = $schedules->filter(function ($schedule) use ($teacherFilter) {
                return $schedule->user->name === $teacherFilter;
            });
        }

        if (!empty($sectionFilter)) {
            $schedules = $schedules->filter(function ($schedule) use ($sectionFilter) {
                return $schedule->Section === $sectionFilter;
            });
        }

        // Get local student records keyed by student_id|schedule_id
        $localStudents = Student::all()->keyBy(function ($s) {
            return ($s->student_id ?? '') . '|' . ($s->schedule_id ?? '');
        });

        $masterlists = collect();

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
                    $masterlists->push((object)[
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
                    $masterlists->push((object)[
                        'id' => null,
                        'student_id' => $studentId,
                        'original_id' => $studentId,
                        'fullname' => $student['fullname'] 
                                    ?? $student['name'] 
                                    ?? trim(($student['first_name'] ?? '') . ' ' . ($student['last_name'] ?? '')) 
                                    ?? null,
                        'status' => $student['status'] ?? 'Active',
                        'preliminaries' => null,
                        'midterms' => null,
                        'finals' => null,
                        'final_grade' => null,
                        'section' => $schedule->Section,
                        'subject' => $schedule->Subject,
                        'teacher_name' => $schedule->user->name,
                        'schedule_id' => $schedule->id,
                        'has_local_data' => false
                    ]);
                }
            }
        }

        // If faculty, filter by their schedule IDs
        if ($currentUser->role === 'Faculty') {
            $facultyScheduleIds = $schedules->where('user_id', $currentUser->id)->pluck('id')->toArray();
            $masterlists = $masterlists->filter(function ($item) use ($facultyScheduleIds) {
                return isset($item->schedule_id) && in_array($item->schedule_id, $facultyScheduleIds);
            });
        }

        // Filters
        $allQuery = $this->getMasterlistQuery();
        if (!in_array(auth()->user()->role, ['Admin', 'Super Admin', 'Secretary'])) {
            $allQuery->where('users.name', auth()->user()->name);
        }
        $allMasterlists = $allQuery->get();
        
        $teachers = $allMasterlists->pluck('teacher_name')->unique()->sort()->values();
        $sections = $allMasterlists->pluck('section')->unique()->sort()->values();
        $subjects = $allMasterlists->pluck('subject')->unique()->sort()->values();

        return view('masterlist', compact('masterlists', 'teachers', 'sections', 'subjects'));
    }
}