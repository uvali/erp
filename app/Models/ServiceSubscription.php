<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ServiceSubscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_id',
        'platform_id',
        'name',
        'provider',
        'description',
        'cost',
        'currency',
        'billing_cycle',
        'start_date',
        'end_date',
        'next_billing_date',
        'auto_renew',
        'status',
        'notes',
    ];

    protected $casts = [
        'cost' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
        'next_billing_date' => 'date',
        'auto_renew' => 'boolean',
    ];

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function platform(): BelongsTo
    {
        return $this->belongsTo(Platform::class);
    }

    public function isExpiringSoon(int $days = 30): bool
    {
        if (!$this->end_date) {
            return false;
        }
        return abs($this->end_date->diffInDays(now())) <= $days;
    }
}
