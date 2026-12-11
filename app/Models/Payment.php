<?php

namespace App\Models;

use App\Support\Money;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    public const STATUSES = ['created' => 'Not completed', 'paid' => 'Paid', 'refunded' => 'Refunded'];

    protected $fillable = [
        'student_id',
        'course_id',
        'enrollment_id',
        'razorpay_order_id',
        'razorpay_payment_id',
        'receipt',
        'amount',
        'currency',
        'status',
        'failure_reason',
        'terms_accepted_at',
        'paid_at',
        'refunded_at',
        'ip_address',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'terms_accepted_at' => 'datetime',
            'paid_at' => 'datetime',
            'refunded_at' => 'datetime',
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

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }

    public function getAmountLabelAttribute(): string
    {
        return Money::inr($this->amount) ?? '';
    }

    /** The amount in paise, which is what Razorpay works in. */
    public function getPaiseAttribute(): int
    {
        return (int) round(((float) $this->amount) * 100);
    }
}
