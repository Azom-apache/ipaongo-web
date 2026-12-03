<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Tender extends Model
{
    public const CATEGORIES = ['Goods', 'Works', 'Services', 'Consultancy', 'Other'];

    public const METHODS = [
        'Open Tendering Method (OTM)',
        'Limited Tendering Method (LTM)',
        'Request for Quotation (RFQ)',
        'Expression of Interest (EOI)',
        'Request for Proposal (RFP)',
        'Direct Procurement',
    ];

    protected $fillable = [
        'title',
        'tender_no',
        'category',
        'procurement_method',
        'organization',
        'project_name',
        'location',
        'description',
        'eligibility',
        'required_documents',
        'estimated_value',
        'tender_security',
        'document_price',
        'publish_date',
        'pre_bid_meeting',
        'submission_deadline',
        'opening_date',
        'submission_address',
        'contact_person',
        'contact_email',
        'contact_phone',
        'document',
        'status',
        'sort_order',
    ];

    protected $casts = [
        'publish_date' => 'date',
        'pre_bid_meeting' => 'datetime',
        'submission_deadline' => 'datetime',
        'opening_date' => 'datetime',
        'status' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    /** Still accepting submissions (no deadline set, or deadline in the future). */
    public function scopeOpen($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('submission_deadline')->orWhere('submission_deadline', '>=', now());
        });
    }

    public function scopeClosed($query)
    {
        return $query->whereNotNull('submission_deadline')->where('submission_deadline', '<', now());
    }

    public function getIsOpenAttribute(): bool
    {
        return !$this->submission_deadline || $this->submission_deadline->isFuture();
    }

    public function getDocumentUrlAttribute(): ?string
    {
        return $this->document ? asset('uploads/tenders/' . $this->document) : null;
    }

    public function listOf(string $field): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $this->{$field}))));
    }
}
