<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    Protected $fillable=['name', 'description'];

   function products(){
    return $this->hasMany(Product::class);
   }
}
