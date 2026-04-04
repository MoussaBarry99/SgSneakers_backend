<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    //
    public function cart(): belongsTo
    {
        return $this->belongsTo(Cart::class);
    }

    public function productVariant(): hasMany
    {
        return $this->belongsTo(ProductVariant::class);
    }

    public function size(): belongsTo
    {
        return $this->belongsTo(Size::class);
    }
}
