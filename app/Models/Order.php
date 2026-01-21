<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'store_place_id',
        'store_name',
        'store_address',
        'store_latitude',
        'store_longitude',
        'order_items',
        'total_amount',
        'status'
    ];

    protected $casts = [
        'order_items' => 'array',
        'store_latitude' => 'float',
        'store_longitude' => 'float',
        'total_amount' => 'float'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}