<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TrainingBatch extends Model
{
    public const STATUSES = [
        'open' => 'Open for admission',
        'full' => 'Full',
        'running' => 'Running',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
    ];

    protected $fillable = ['course_id', 'name', 'start_date', 'end_date', 'timing', 'seats', 'fee', 'status', 'is_active'];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'seats' => 'integer',
            'fee' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
    public function applications(): HasMany
    {
        return $this->hasMany(TrainingApplication::class, 'batch_id');
    }
    public function admitted(): HasMany
    {
        return $this->applications()->where('status', 'admitted');
    }

    public function scopeOpenForApplication(Builder $query): Builder
    {
        return $query->where('is_active', true)->where('status', 'open');
    }

    /** Batch ki fee, nahi to course ki fee. */
    public function getEffectiveFeeAttribute()
    {
        return $this->fee ?? $this->course?->fee;
    }

    public function seatsLeft(): ?int
    {
        return $this->seats === null ? null : max(0, $this->seats - $this->admitted()->count());
    }
}
