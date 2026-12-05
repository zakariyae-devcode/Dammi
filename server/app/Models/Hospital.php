<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hospital extends Model
{
    use HasUuid;

    protected $fillable = [
        'name',
        'city',
        'address',
        'phone',
        'latitude',
        'longitude',
    ];
}
