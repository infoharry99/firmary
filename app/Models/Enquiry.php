<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    public const STATUSES = [
        'new' => 'New',
        'reviewed' => 'Reviewed',
        'scheduled' => 'Scheduled',
        'archived' => 'Archived',
    ];

    public const ENQUIRY_TYPES = [
        'audit' => 'Practice Automation Audit',
        'discovery' => 'Free 20-Min Discovery Call',
        'general' => 'General Enquiry',
    ];

    protected $fillable = [
        'full_name',
        'business_email',
        'company_name',
        'phone_number',
        'team_size',
        'enquiry_type',
        'message',
        'status',
        'admin_notes',
    ];

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status ?? 'new');
    }

    public function enquiryTypeLabel(): string
    {
        return self::ENQUIRY_TYPES[$this->enquiry_type] ?? ucfirst($this->enquiry_type);
    }
}
