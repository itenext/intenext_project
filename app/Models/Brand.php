<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Brand extends Model
{
    /** Allowed relationship types (value => label). */
    public const RELATIONSHIPS = [
        'owned_brand' => 'Owned Brand',
        'developed_by_intenext' => 'Developed by Intenext',
        'client_project' => 'Client Project',
        'partner_initiative' => 'Partner Initiative',
        'supported_initiative' => 'Supported Initiative',
    ];

    protected $fillable = [
        'name',
        'slug',
        'logo',
        'category',
        'relationship_type',
        'short_description',
        'description',
        'website_url',
        'is_featured',
        'sort_order',
        'is_active',
        'meta_title',
        'meta_description',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function getRelationshipLabelAttribute(): ?string
    {
        return self::RELATIONSHIPS[$this->relationship_type] ?? null;
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    /** Gallery / project images stored in the media table. */
    public function media(): MorphMany
    {
        return $this->morphMany(Media::class, 'model');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }
}
