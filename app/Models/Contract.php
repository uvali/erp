<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Contract extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'sponsor_id',
        'contract_number',
        'title',
        'type',
        'total_value',
        'currency',
        'start_date',
        'end_date',
        'payment_schedule',
        'installments',
        'status',
        'description',
        'terms',
        'association_obligations',
        'sponsor_obligations',
        'document_path',
        'signed_date',
        'signed_by',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'signed_date' => 'date',
        'total_value' => 'decimal:2',
    ];

    protected $appends = ['paid_amount', 'remaining_amount', 'progress_percentage'];

    public function sponsor(): BelongsTo
    {
        return $this->belongsTo(Sponsor::class);
    }

    public function contributions(): HasMany
    {
        return $this->hasMany(Contribution::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getPaidAmountAttribute(): float
    {
        return $this->contributions()->where('status', 'received')->sum('amount');
    }

    public function getRemainingAmountAttribute(): float
    {
        return max(0, ($this->total_value ?? 0) - $this->paid_amount);
    }

    public function getProgressPercentageAttribute(): float
    {
        if (!$this->total_value || $this->total_value == 0) {
            return 0;
        }
        return min(100, round(($this->paid_amount / $this->total_value) * 100, 1));
    }

    public function isExpired(): bool
    {
        return $this->end_date && $this->end_date->isPast() && $this->status === 'active';
    }

    public function isFullyPaid(): bool
    {
        return $this->total_value && $this->paid_amount >= $this->total_value;
    }

    public static function generateContractNumber(): string
    {
        $year = date('Y');
        $lastContract = static::whereYear('created_at', $year)
            ->orderBy('id', 'desc')
            ->first();

        $sequence = $lastContract ? (int)substr($lastContract->contract_number, -4) + 1 : 1;

        return sprintf('CTR-%s-%04d', $year, $sequence);
    }
}
