<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Enrollment extends Model
{
    public const STATUSES = ['active' => 'Active', 'expired' => 'Expired', 'cancelled' => 'Cancelled'];

    protected $fillable = [
        'student_id',
        'course_id',
        'status',
        'source',
        'amount_paid',
        'granted_by',
        'access_expires_at',
        'passed_at',
        'best_score',
    ];

    protected function casts(): array
    {
        return [
            'amount_paid' => 'decimal:2',
            'access_expires_at' => 'datetime',
            'passed_at' => 'datetime',
            'best_score' => 'integer',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function grantedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'granted_by');
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }

    /** Active and not past its end date. */
    public function isUsable(): bool
    {
        return $this->status === 'active'
            && (! $this->access_expires_at || $this->access_expires_at->isFuture());
    }

    /** Attempts still allowed, or null when the course allows unlimited attempts. */
    public function attemptsLeft(): ?int
    {
        $max = $this->course?->quiz_max_attempts;

        return $max === null ? null : max(0, $max - $this->attempts()->count());
    }
}
