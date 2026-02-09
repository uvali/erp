<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContributionItem extends Model
{
    protected $fillable = [
        'contribution_id',
        'item_name',
        'description',
        'quantity',
        'unit',
        'estimated_value',
    ];

    protected $casts = [
        'estimated_value' => 'decimal:2',
    ];

    public function contribution(): BelongsTo
    {
        return $this->belongsTo(Contribution::class);
    }
}
