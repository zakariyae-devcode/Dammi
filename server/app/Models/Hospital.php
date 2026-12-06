<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Hospital extends Model
{
    use HasUuids;

    protected $fillable = [
        'name',
        'city',
        'address',
        'phone',
        'latitude',
        'longitude',
    ];


    public function bloodRequests(): HasMany
    {
        return $this->hasMany(BloodRequest::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }
}
