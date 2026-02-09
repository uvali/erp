<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Sponsor extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'company_name',
        'supporter_type_id',
        'email',
        'phone',
        'website',
        'address',
        'fiscal_code',
        'registration_number',
        'notes',
        'logo_path',
        'partnership_start',
        'partnership_end',
        'status',
    ];

    protected $casts = [
        'partnership_start' => 'date',
        'partnership_end' => 'date',
    ];

    public function supporterType(): BelongsTo
    {
        return $this->belongsTo(SupporterType::class);
    }

    public function contacts(): HasMany
    {
        return $this->hasMany(SponsorContact::class);
    }

    public function communications(): HasMany
    {
        return $this->hasMany(SponsorCommunication::class);
    }

    public function contracts(): HasMany
    {
        return $this->hasMany(Contract::class);
    }

    public function contributions(): HasMany
    {
        return $this->hasMany(Contribution::class);
    }

    public function primaryContact()
    {
        return $this->contacts()->where('is_primary', true)->first();
    }

    public function getTotalContributionsAttribute(): float
    {
        return $this->contributions()->where('status', 'received')->sum('amount');
    }
}
