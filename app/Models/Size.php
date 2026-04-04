<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class size extends Model
{
    public function stock(): hasMany
    {
        return $this->hasMany(Stock::class);
    }

    public function cart_items(): hasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function order_items(): hasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
