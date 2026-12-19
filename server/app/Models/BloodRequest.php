<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Enums\BloodType;
use App\Enums\Urgency;
use App\Enums\RequestStatus;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\Builder;

class BloodRequest extends Model
{
    use HasUuids, Prunable;

    
    protected $guarded = ["id"];
    
    protected $fillable = [
        'requester_id', 'hospital_id', 'blood_type',
        'patient_name','patient_age',
        'units_needed', 'units_fulfilled', 'urgency',
        'contact_phone', 'notes', 'status',
        'approved_by', 'approved_at', 'expires_at',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
        'expires_at' => 'datetime',
        'blood_type' => BloodType::class,
        'urgency' => Urgency::class,
        'status' => BloodRequestStatus::class,
    ];

    public function prunable(): Builder  // دالة الحدف التلقائي لطلبات المرفوضة والمنتهية
    {
        return static::whereIn('status', [
            RequestStatus::REJECTED,
            RequestStatus::EXPIRED,
        ])
        ->where('updated_at', '<=', now()->subDays(config('app.blood_request_prune_after_days')));
    }   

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
