<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    protected $fillable = [
        'certificate_no',
        'student_id',
        'course_id',
        'quiz_attempt_id',
        'student_name',
        'course_title',
        'issued_on',
        'status',
        'revoked_reason',
        'revoked_at',
    ];

    protected $casts = ['issued_on' => 'date', 'revoked_at' => 'datetime'];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function isValid(): bool
    {
        return $this->status === 'valid';
    }
}
