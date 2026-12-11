<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingApplication extends Model
{
    public const STATUSES = [
        'new' => 'New',
        'contacted' => 'Contacted',
        'admitted' => 'Admitted',
        'waitlisted' => 'Waitlisted',
        'rejected' => 'Rejected',
        'dropped' => 'Dropped',
    ];

    protected $fillable = [
        'course_id',
        'batch_id',
        'name',
        'email',
        'phone',
        'city',
        'qualification',
        'message',
        'status',
        'admin_notes',
        'admitted_at',
        'ip_address',
    ];

    protected function casts(): array
    {
        return ['admitted_at' => 'datetime'];
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
    public function batch()
    {
        return $this->belongsTo(TrainingBatch::class, 'batch_id');
    }
    public function attendances()
    {
        return $this->hasMany(TrainingAttendance::class, 'application_id');
    }
}
