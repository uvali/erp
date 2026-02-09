<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ResourceCategory extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'parent_id',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(ResourceCategory::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(ResourceCategory::class, 'parent_id');
    }

    public function resources(): HasMany
    {
        return $this->hasMany(Resource::class, 'category_id');
    }
}
