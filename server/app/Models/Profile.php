<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Profile extends Model
{
    use HasUuids, HasFactory; 
    
    protected $fillable=[
        "first_name",
        "last_name",
        "cin",
        "phone",
        "city",
        "address",
    ];
    protected $guarded = ["id"];


    public function user():BelongsTo
    {
       return $this->belongsTo(User::class);
    }
}
