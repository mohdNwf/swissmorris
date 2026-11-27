<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A website enquiry (Admin → Enquiries).
 */
class Contact extends Model
{
    /**
     * Options for the "I'm contacting about" select on the contact form.
     */
    public const TOPICS = [
        'General Enquiry',
        'Product Enquiry',
        'Price Enquiry',
        'Order Support',
        'Servicing & Repair',
        'Warranty',
        'Other',
    ];

    protected $guarded = [];

    protected $casts = [
        'has_read' => 'boolean',
        'replied' => 'boolean',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class)->withTrashed();
    }

    /**
     * Phone with country code, e.g. "+91 8725028882".
     */
    public function getFullPhoneAttribute(): ?string
    {
        if (! $this->phone) {
            return null;
        }

        return trim(($this->country_code ? '+'.ltrim($this->country_code, '+').' ' : '').$this->phone);
    }

    /**
     * The enquiry email belongs to a registered user.
     */
    public function isRegistered(): bool
    {
        return $this->email && User::where('email', $this->email)->exists();
    }

    public function scopeUnread($query)
    {
        return $query->where('has_read', false);
    }
}
