<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'list_id',
        'item_name',
        'product_code',
        'product_info',
        'quantity',
        'purchased'
    ];

    protected $casts = [
        'product_info' => 'array',
        'quantity' => 'integer',
        'purchased' => 'boolean'
    ];

    public function shoppingList()
    {
        return $this->belongsTo(ShoppingList::class, 'list_id');
    }
}