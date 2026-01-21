<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    protected $fillable = [
        'place_id', 
        'name', 
        'address', 
        'latitude', 
        'longitude', 
        'store_info'
    ];
    
    protected $casts = [
        'store_info' => 'array',
        'latitude' => 'float',
        'longitude' => 'float'
    ];
}