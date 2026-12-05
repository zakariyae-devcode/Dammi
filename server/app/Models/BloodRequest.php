<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BloodRequest extends Model
{
     use HasUuids;

    protected $fillable = [
        'requester_id', 'hospital_id', 'blood_type',
        'units_needed', 'units_fulfilled', 'urgency',
        'contact_phone', 'notes', 'status',
        'approved_by', 'approved_at', 'expires_at',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    public function hospital(): BelongsTo
    {
        return $this->belongsTo(Hospital::class);
    }
    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
