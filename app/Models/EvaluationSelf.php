<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EvaluationSelf extends Model
{
    use HasFactory;

  protected $table = 'self_evaluations';
  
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

    public function evaluator()
    {
        return $this->belongsTo(User::class, 'evaluator_id');
    }

    public function evaluatee()
    {
        return $this->belongsTo(User::class, 'evaluatee_id');
    }

    public function getEvaluatorNameAttribute()
    {
        return $this->evaluator?->name ?? 'Unknown';
    }

    public function getEvaluateeNameAttribute()
    {
        return $this->evaluatee?->name ?? 'Unknown';
    }

    public function getCommentPreviewAttribute()
    {
        return str()->limit(strip_tags($this->comments), 100);
    }

    public function getFormattedObservationDateAttribute()
    {
        return $this->observation_date?->format('F j, Y') ?? 'N/A';
    }

    public function scopeFilter($query, $filters)
    {
        if (!empty($filters['evaluator_id'])) {
            $query->where('evaluator_id', $filters['evaluator_id']);
        }

        if (!empty($filters['date'])) {
            $query->whereDate('observation_date', $filters['date']);
        }
    }

    /** Helper: Check if it's self-evaluation */
    public function isSelfEvaluation(): bool
    {
        return $this->evaluator_id === $this->evaluatee_id;
    }
}
