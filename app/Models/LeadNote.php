<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeadNote extends Model
{
    public const TYPES = [
        'note' => 'Note',
        'status_change' => 'Status change',
        'assigned' => 'Assignment',
        'call' => 'Call',
    ];

    protected $fillable = ['enquiry_id', 'user_id', 'type', 'note'];

    public function enquiry(): BelongsTo
    {
        return $this->belongsTo(Enquiry::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
