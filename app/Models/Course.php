<?php

namespace App\Models;

use App\Support\Money;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    public const TYPES = [
        'certification' => 'Certification Programs',
        'training' => 'Professional Training Courses',
    ];

    protected $fillable = [
        'type',
        'title',
        'slug',
        'icon',
        'thumbnail',
        'short_description',
        'overview',
        'what_you_learn',
        'syllabus',
        'skills',
        'projects',
        'eligibility',
        'duration',
        'fee',
        'fee_note',
        'pass_percentage',
        'is_featured',
        'sort_order',
        'is_active',
        'meta_title',
        'meta_description',
    ];

    protected function casts(): array
    {
        return [
            'what_you_learn' => 'array',
            'skills' => 'array',
            'projects' => 'array',
            'fee' => 'decimal:2',
            'pass_percentage' => 'integer',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function scopeOfType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    /** Published = active. Kept free of ordering so it is safe inside count() and min(). */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('title');
    }

    /** A course page is kept out of Google until it has real content. */
    public function getHasContentAttribute(): bool
    {
        return filled($this->overview) || filled($this->syllabus) || ! empty($this->what_you_learn);
    }

    public function getFeeLabelAttribute(): ?string
    {
        return Money::inr($this->fee);
    }

    public function url(): string
    {
        return route($this->type === 'certification' ? 'courses.certification.show' : 'courses.training.show', $this->slug);
    }
}
