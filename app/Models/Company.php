<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    protected $fillable = [
        'cif',
        'name',
        'slug',
        'email',
        'phone',
        'website',
        'logo_url',
        'advance_booking_days',
        'cancellation_notice_hours',
        'rescheduling_notice_hours',
        'payment_type',
        'requires_confirmation',
        'allow_recurring',
        'is_active',
        'address',
        'postal_code',
        'country',
        'city',
        'province',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'requires_confirmation' => 'boolean',
        'allow_recurring' => 'boolean',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}