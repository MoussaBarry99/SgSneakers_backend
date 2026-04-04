<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    public function user(): belongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function carteItem(): hasMany
    {
        return $this->belongsTo(CarteItem::class);
    }
}
