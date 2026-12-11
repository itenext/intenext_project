<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingAttendance extends Model
{
    public const STATUSES = ['present' => 'Present', 'absent' => 'Absent', 'leave' => 'Leave'];

    protected $fillable = ['batch_id', 'application_id', 'date', 'status'];

    protected function casts(): array
    {
        return ['date' => 'date'];
    }

    public function batch()
    {
        return $this->belongsTo(TrainingBatch::class, 'batch_id');
    }
    public function application()
    {
        return $this->belongsTo(TrainingApplication::class, 'application_id');
    }
}
