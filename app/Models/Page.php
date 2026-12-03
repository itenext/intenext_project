<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Page extends Model
{
    public const TYPES = ['static' => 'Static page', 'landing' => 'SEO landing page'];

    protected $fillable = [
        'type',
        'slug',
        'title',
        'summary',
        'content',
        'location_id',
        'is_active',
        'meta_title',
        'meta_description',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
