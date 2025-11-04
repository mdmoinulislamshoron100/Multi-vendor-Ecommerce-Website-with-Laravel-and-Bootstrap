<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name', 'slug', 'commission', 'status'
    ];

    public function subcategories(){
        return $this->hasMany(Subcategory::class, 'category_id', 'id');
    }
}
