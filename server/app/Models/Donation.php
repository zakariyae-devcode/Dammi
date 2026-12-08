<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use APP\Enums\DonationStatus;
class Donation extends Model
{
    use HasUuids;
    protected $guarded = ["id"];
    protected $fillable = [
        'blood_request_id', 'donor_id', 'status', 'donated_at',
    ];

    protected $casts = [
        'donated_at' => 'datetime',
        'status' => DonationStatus::class,
    ];

    public function bloodRequest(): BelongsTo
    {
        return $this->belongsTo(BloodRequest::class);
    }

    public function donor(): BelongsTo
    {
        return $this->belongsTo(Donor::class);
    }
}
