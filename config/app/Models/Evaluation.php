<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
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
        'settings',
        'participants',
        'faculty_signature',
    ];

    protected $casts = [
        'responses' => 'array',
        'settings' => 'array',
        'participants' => 'array',
        'observation_date' => 'date',
    ];

    /**
     * Relationship: Evaluator (user who submitted the evaluation)
     */
    public function evaluator()
    {
        return $this->belongsTo(User::class, 'evaluator_id');
    }

    /**
     * Relationship: Evaluatee (faculty being evaluated)
     */
    public function evaluatee()
    {
        return $this->belongsTo(User::class, 'evaluatee_id');
    }

    /**
     * Accessor: Evaluator name
     */
    public function getEvaluatorNameAttribute()
    {
        return $this->evaluator?->name ?? 'Unknown';
    }

    /**
     * Accessor: Evaluatee name
     */
    public function getEvaluateeNameAttribute()
    {
        return $this->evaluatee?->name ?? 'Unknown';
    }

    /**
     * Accessor: Comment preview (optional)
     */
    public function getCommentPreviewAttribute()
    {
        return str()->limit(strip_tags($this->comments), 100);
    }

    /**
     * Accessor: Formatted Observation Date (e.g. "August 7, 2025")
     */
    public function getFormattedObservationDateAttribute()
    {
        return $this->observation_date?->format('F j, Y') ?? 'N/A';
    }

    /**
     * Scope: Filter by evaluator_id and/or observation_date
     */
    public function scopeFilter($query, $filters)
    {
        if (!empty($filters['evaluator_id'])) {
            $query->where('evaluator_id', $filters['evaluator_id']);
        }

        if (!empty($filters['date'])) {
            $query->whereDate('observation_date', $filters['date']);
        }
    }
}
