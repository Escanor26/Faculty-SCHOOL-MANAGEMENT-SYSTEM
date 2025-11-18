<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'week',
        'is_present',
        'updated_by',
        'notes'
    ];

    protected $casts = [
        'is_present' => 'boolean',
        'week' => 'integer'
    ];

    /**
     * Get the student that owns the attendance record.
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the user who last updated this attendance record.
     */
    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Scope to filter by week
     */
    public function scopeByWeek($query, $week)
    {
        return $query->where('week', $week);
    }

    /**
     * Scope to filter by present status
     */
    public function scopePresent($query)
    {
        return $query->where('is_present', true);
    }

    /**
     * Scope to filter by absent status
     */
    public function scopeAbsent($query)
    {
        return $query->where('is_present', false);
    }

    /**
     * Get attendance rate for a specific student
     */
    public static function getStudentAttendanceRate($studentId)
    {
        $totalWeeks = 18;
        $presentCount = self::where('student_id', $studentId)
                           ->where('is_present', true)
                           ->count();
        
        return $totalWeeks > 0 ? round(($presentCount / $totalWeeks) * 100, 2) : 0;
    }

    /**
     * Get attendance statistics for a section
     */
    public static function getSectionStats($scheduleId)
    {
        $students = Student::where('schedule_id', $scheduleId)
                          ->where('status', 'Active')
                          ->get();

        if ($students->isEmpty()) {
            return ['total_students' => 0, 'weekly_stats' => [], 'overall_rate' => 0];
        }

        $studentIds = $students->pluck('id');
        $stats = [
            'total_students' => $students->count(),
            'weekly_stats' => [],
            'overall_rate' => 0
        ];

        $totalRate = 0;
        for ($week = 1; $week <= 18; $week++) {
            $presentCount = self::whereIn('student_id', $studentIds)
                               ->where('week', $week)
                               ->where('is_present', true)
                               ->count();
            
            $weekRate = round(($presentCount / $students->count()) * 100, 2);
            $stats['weekly_stats'][$week] = [
                'present' => $presentCount,
                'absent' => $students->count() - $presentCount,
                'rate' => $weekRate
            ];
            $totalRate += $weekRate;
        }

        $stats['overall_rate'] = round($totalRate / 18, 2);
        return $stats;
    }

    /**
     * Get perfect attendance students (100% attendance)
     */
    public static function getPerfectAttendanceStudents($scheduleId = null)
    {
        $query = Student::whereHas('attendances', function($q) {
            $q->where('is_present', true);
        }, '=', 18)
        ->whereDoesntHave('attendances', function($q) {
            $q->where('is_present', false);
        })
        ->where('status', 'Active');

        if ($scheduleId) {
            $query->where('schedule_id', $scheduleId);
        }

        return $query->with('schedule')->get();
    }

    /**
     * Get students with low attendance (below threshold)
     */
    public static function getLowAttendanceStudents($threshold = 75, $scheduleId = null)
    {
        $students = Student::where('status', 'Active');
        
        if ($scheduleId) {
            $students->where('schedule_id', $scheduleId);
        }
        
        $students = $students->with('schedule')->get();
        
        return $students->filter(function($student) use ($threshold) {
            $attendanceRate = self::getStudentAttendanceRate($student->id);
            return $attendanceRate < $threshold;
        });
    }


    public static function bulkUpdateWeek($studentIds, $week, $isPresent, $updatedBy)
    {
        try {
            foreach ($studentIds as $studentId) {
                self::updateOrCreate(
                    [
                        'student_id' => $studentId,
                        'week' => $week
                    ],
                    [
                        'is_present' => $isPresent,
                        'updated_by' => $updatedBy
                    ]
                );
            }
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }
}