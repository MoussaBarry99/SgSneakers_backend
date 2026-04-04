<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class categorie extends Model
{
    public function product(): belongToMany
    {
        return $this->belongToMany(Product::class,'product_categories');
    }

    public function parent(): belongToMany
    {
        return $this->belongToMany(Category::class,'parent_id');
    }

    public function children(): hasMany
    {
        return $this->hasMany(Category::class,'parent_id');
    }
}
