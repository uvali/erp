<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PerformanceReview extends Model
{
    use HasFactory;
    protected $fillable = [
        'employee_id',
        'reviewer_id',
        'review_date',
        'period',
        'rating',
        'strengths',
        'areas_for_improvement',
        'goals',
        'comments',
        'status',
    ];

    protected $casts = [
        'review_date' => 'date',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }
}
