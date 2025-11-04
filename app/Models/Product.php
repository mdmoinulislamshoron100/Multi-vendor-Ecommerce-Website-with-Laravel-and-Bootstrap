<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'vendor_id',
        'category_id',
        'subcategory_id',
        'brand_id',
        'title',
        'slug',
        'price',
        'old_price',
        'discount',
        'quantity',
        'description',
        'model',
        'size',
        'warranty',
        'additional_description',
        'status',
        'product_image',
    ];

    public function category(){
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    public function subcategory(){
        return $this->belongsTo(Subcategory::class, 'subcategory_id', 'id');
    }

    public function brand(){
        return $this->belongsTo(Brand::class, 'brand_id', 'id');
    }
    public function vendor(){
        return $this->belongsTo(Vendor::class, 'vendor_id', 'id');
    }


}
