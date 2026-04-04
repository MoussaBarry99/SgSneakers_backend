<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class stock extends Model
{
    public function productVariant(): belongsTo
    {
        return $this->belongsTo(ProductVariant::class);
    }
}
