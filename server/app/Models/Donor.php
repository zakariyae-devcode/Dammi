<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Donor extends Model
{
    use HasUuid;

    protected $fillable = [
        'user_id',
        'blood_type',
        'city',
        'latitude',
        'longitude',
        'last_donation_date',
        'is_available',
    ];

    protected $casts = [
        'last_donation_date' => 'date',
        'is_available' => 'boolean',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }
}
