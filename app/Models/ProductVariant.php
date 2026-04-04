<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class product_variant extends Model
{
    //
    public function product(): belongTo
    {
        return $this->belongTo(Product::class);
    }


    public function color(): belongTo
    {
        return $this->belongTo(Color::class);
    }


    public function stock(): hasMany
    {
        return $this->hasMany(Stock::class);
    }

    public function orderItem(): hasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function carteItem(): hasMany
    {
        return $this->hasMany(CaterItem::class);
    }
}
