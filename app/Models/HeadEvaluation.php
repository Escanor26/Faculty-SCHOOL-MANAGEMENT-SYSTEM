<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HeadEvaluation extends Model
{
    use HasFactory;

    protected $fillable = [
        'evaluator_id',
        'evaluatee_id',
        'responses',
        'comments',
        'strengths',
        'suggestions',
        'observation_date',
        'faculty_signature',
        'total_score',
        'descriptive_rating',
    ];

    protected $casts = [
        'responses' => 'array',
        'observation_date' => 'date',
    ];

    public function getFormattedObservationDateAttribute()
    {
        return $this->observation_date->format('F d, Y');
    }
}
