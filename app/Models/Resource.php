<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Resource extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'code',
        'category_id',
        'description',
        'quantity',
        'min_quantity',
        'unit',
        'location',
        'unit_price',
        'currency',
        'condition',
        'status',
        'purchase_date',
        'warranty_until',
        'serial_number',
        'notes',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'purchase_date' => 'date',
        'warranty_until' => 'date',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(ResourceCategory::class, 'category_id');
    }

    public function allocations(): HasMany
    {
        return $this->hasMany(ResourceAllocation::class);
    }

    public function activeAllocations(): HasMany
    {
        return $this->allocations()->where('status', 'active');
    }

    public function isLowStock(): bool
    {
        return $this->quantity <= $this->min_quantity;
    }

    public function getAvailableQuantityAttribute(): int
    {
        $allocated = $this->activeAllocations()->sum('quantity');
        return max(0, $this->quantity - $allocated);
    }
}
