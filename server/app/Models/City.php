<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

use Illuminate\Database\Eloquent\Relations\HasMany;

class City extends Model
{
    use HasUuids;

    protected $fillable = ['name', 'name_ar', 'latitude', 'longitude'];

    public function hospitals(): HasMany
    {
        return $this->hasMany(Hospital::class);
    }

    public function donors(): HasMany
    {
        return $this->hasMany(Donor::class);
    }
}
