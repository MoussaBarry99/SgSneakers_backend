<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable =['name','price','description','categorie_id','stock','image_url'];

    function category(){
      return  $this->belongTo(Category::class);
    }

    function OrderItems(){
        return $this->hasMany(OrderItem::class);
    }
}
