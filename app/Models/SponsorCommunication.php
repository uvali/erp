<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SponsorCommunication extends Model
{
    protected $fillable = [
        'sponsor_id',
        'user_id',
        'type',
        'subject',
        'content',
        'communication_date',
        'outcome',
        'follow_up_date',
    ];

    protected $casts = [
        'communication_date' => 'datetime',
        'follow_up_date' => 'datetime',
    ];

    public function sponsor(): BelongsTo
    {
        return $this->belongsTo(Sponsor::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
