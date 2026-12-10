<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Event extends Model
{
    protected $fillable = [
        'brand_id',
        'title',
        'slug',
        'description',
        'venue',
        'start_date',
        'end_date',
        'image',
        'registration_url',
        'is_featured',
        'is_active',
        'meta_title',
        'meta_description',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'datetime',
            'end_date' => 'datetime',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /** Not finished yet: no date set, or the end date (or start date, if there is no end) is still ahead. */
    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->where(function (Builder $q) {
                $q->whereNull('start_date')
                    ->orWhereRaw('COALESCE(end_date, start_date) >= ?', [now()]);
            })
            ->orderBy('start_date');
    }

    /** Finished events, newest first. */
    public function scopePast(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->whereNotNull('start_date')
            ->whereRaw('COALESCE(end_date, start_date) < ?', [now()])
            ->orderByDesc('start_date');
    }
}
