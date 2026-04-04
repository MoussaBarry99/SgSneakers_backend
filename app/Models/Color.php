<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class color extends Model
{
    public function product_variant(): hasMany
    {
        return $this->hasMany(ProductVariant::class);
    }
}
