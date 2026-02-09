<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class ResourceAllocation extends Model
{
    protected $fillable = [
        'resource_id',
        'allocatable_type',
        'allocatable_id',
        'quantity',
        'allocated_from',
        'allocated_until',
        'allocated_by',
        'purpose',
        'status',
        'notes',
    ];

    protected $casts = [
        'allocated_from' => 'date',
        'allocated_until' => 'date',
    ];

    public function resource(): BelongsTo
    {
        return $this->belongsTo(Resource::class);
    }

    public function allocatable(): MorphTo
    {
        return $this->morphTo();
    }

    public function allocatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'allocated_by');
    }
}
