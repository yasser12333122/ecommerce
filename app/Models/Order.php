<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'total',
        'is_checked', // optional if you want to track order status
    ];

    // Relationship: one order has many items
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}

