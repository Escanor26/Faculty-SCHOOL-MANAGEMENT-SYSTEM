<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'Code',
        'Subject',
        'Section',
        'Day',
        'Start_time',
        'End_time',
        'Room',
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

        public function students()
    {
        return $this->hasMany(Student::class);
    }

}