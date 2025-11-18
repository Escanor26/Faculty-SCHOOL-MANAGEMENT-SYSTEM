<?php

namespace App\Imports;

use App\Models\Student;
use App\Models\Schedule;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Str;

class StudentsImport implements ToCollection, WithHeadingRow
{
    protected $user;

    public function __construct($user)
    {
        $this->user = $user;
    }

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            $schedule = Schedule::find($row['schedule_id'] ?? null);

            if (!$schedule) continue;

            if (!in_array($this->user->role, ['Admin', 'Super Admin', 'Secretary']) && $schedule->user_id !== $this->user->id) {
                continue;
            }

            Student::updateOrCreate(
                [
                    'student_id' => strtoupper(trim($row['student_id'])),
                    'schedule_id' => $schedule->id,
                ],
                [
                    'fullname' => ucwords(strtolower(trim($row['fullname']))),
                    'status'   => $row['status'] ?? 'Active',
                ]
            );
        }
    }
}
