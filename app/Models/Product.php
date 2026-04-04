<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    public function brand(): belongTo
    {
        return $this->belongTo(Brand::class);
    }

    public function categories(): belongToMany
    {
        return $this->belongToMany(ProductCategory::class,'product_categories');
    }

    public function product_image(): hasMany
    {
        return $this->hasMany(ProductImage::class);
    }

    public function product_variant(): hasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    // Scope pour produit actifs
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    // Scope filtre par genre
    public function scopeGender($query, $gender)
    {
        return $query->where('gender', $gender);
    }
}
