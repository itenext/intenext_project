<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkshopEnquiry extends Model
{
    public const STATUSES = [
        'new' => 'New',
        'contacted' => 'Contacted',
        'quotation_sent' => 'Quotation sent',
        'confirmed' => 'Confirmed',
        'declined' => 'Declined',
        'completed' => 'Completed',
    ];

    protected $fillable = [
        'topic_id',
        'topic_name',
        'package_id',
        'duration',
        'college_name',
        'institution_type',
        'address',
        'contact_person',
        'designation',
        'email',
        'phone',
        'students_count',
        'preferred_date',
        'requirements',
        'status',
        'admin_notes',
        'ip_address',
    ];

    protected function casts(): array
    {
        return ['preferred_date' => 'date', 'students_count' => 'integer'];
    }

    public function topic()
    {
        return $this->belongsTo(WorkshopTopic::class, 'topic_id');
    }
    public function package()
    {
        return $this->belongsTo(WorkshopPackage::class, 'package_id');
    }
    public function quotations()
    {
        return $this->hasMany(WorkshopQuotation::class, 'enquiry_id');
    }
}
