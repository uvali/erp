<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Platform extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'type',
        'url',
        'description',
        'status',
        'credentials',
        'notes',
    ];

    protected $casts = [
        'credentials' => 'encrypted:array',
    ];

    protected $hidden = [
        'credentials',
    ];

    public function subscriptions(): HasMany
    {
        return $this->hasMany(ServiceSubscription::class);
    }
}
