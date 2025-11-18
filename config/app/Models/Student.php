<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;
    protected $fillable = [
        'schedule_id',
        'student_id',
        'fullname',
        'status',
        'preliminaries',
        'midterms',
        'finals',
        'final_grade',
    ];
    
    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }
}