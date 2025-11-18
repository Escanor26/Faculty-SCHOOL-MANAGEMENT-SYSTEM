<?php

namespace App\Exports;

use App\Models\Student;
use App\Models\Schedule;
use Maatwebsite\Excel\Concerns\FromCollection;


class UsersExport implements FromCollection
{
    protected $scheduleId;

    public function __construct($scheduleId = null)
    {
        $this->scheduleId = $scheduleId;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $rows = collect();

        // Add formal heading
        $rows->push(['', '', '', '', '', '', '']);
        $rows->push(['STUDENT GRADE SHEET', '', '', '', '', '', '']);
        $rows->push(['', '', '', '', '', '', '']);

        if ($this->scheduleId) {
            $schedule = Schedule::with('user')->find($this->scheduleId);
            $rows->push(['Section:', $schedule->Section, '', '', '', '', '']);
            $rows->push(['Subject:', $schedule->Subject, '', '', '', '', '']);
            $rows->push(['Instructor:', $schedule->user->name, '', '', '', '', '']);
            $rows->push(['Department:', $schedule->user->department, '', '', '', '', '']);
            $rows->push(['', '', '', '', '', '', '']);
        }

        // Table header
        $rows->push([
            'Student ID', 'Full Name', 'Status', 'Preliminaries', 'Midterms', 'Finals', 'Final Grade'
        ]);

        $students = $this->scheduleId
            ? Student::where('schedule_id', $this->scheduleId)->get([
                'student_id', 'fullname', 'status', 'preliminaries', 'midterms', 'finals', 'final_grade'
            ])
            : Student::all([
                'student_id', 'fullname', 'status', 'preliminaries', 'midterms', 'finals', 'final_grade'
            ]);

        foreach ($students as $student) {
            $rows->push([
                $student->student_id,
                $student->fullname,
                $student->status,
                $student->preliminaries,
                $student->midterms,
                $student->finals,
                $student->final_grade,
            ]);
        }

        return $rows;
    }
}
