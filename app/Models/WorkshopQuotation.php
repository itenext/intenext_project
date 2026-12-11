<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkshopQuotation extends Model
{
    public const STATUSES = ['draft' => 'Draft', 'sent' => 'Sent', 'accepted' => 'Accepted', 'rejected' => 'Rejected'];

    protected $fillable = ['enquiry_id', 'quotation_no', 'items', 'total', 'valid_until', 'notes', 'status', 'sent_at'];

    protected function casts(): array
    {
        return [
            'items' => 'array',
            'total' => 'decimal:2',
            'valid_until' => 'date',
            'sent_at' => 'datetime',
        ];
    }

    public function enquiry()
    {
        return $this->belongsTo(WorkshopEnquiry::class, 'enquiry_id');
    }
}
