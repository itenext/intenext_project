<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Location extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'type',
        'introduction',
        'content',
        'is_published',
        'meta_title',
        'meta_description',
    ];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public function pages(): HasMany
    {
        return $this->hasMany(Page::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('name');
    }
}
