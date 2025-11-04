<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(){
        $carousels = Banner::where('status', 1)->latest()->get();
        $latestProducts = Product::with(['category:id,name,slug', 'subcategory:id,name,slug'])->select(['id', 'title', 'slug', 'price', 'old_price', 'discount', 'warranty', 'product_image', 'quantity', 'category_id', 'subcategory_id'])
            ->where('status', 1)
            ->orderBy('id', 'desc')
            ->limit(8)
            ->get();
        return view('home', compact(['carousels', 'latestProducts']));
    }
}
