<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    public function order(): belongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function productVariant(): belongsTo
    {
        return $this->belongsTo(ProductVariant::class);
    }

    public function size(): belongsTo
    {
        return $this->belongsTo(Size::class);
    }
}
