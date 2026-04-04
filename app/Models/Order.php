<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{


    public function user(): belongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function payment(): hasOne
    {
        return $this->hasOne(Payment::class);
    }

    public function shipment(): hasOne
    {
        return $this->hasOne(Shipment::class);
    }

    public function orderItem(): hasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
