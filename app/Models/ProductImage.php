<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class product_image extends Model
{
    public function product(): belongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
