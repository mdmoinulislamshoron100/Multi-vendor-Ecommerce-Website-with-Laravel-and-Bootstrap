<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function category($categorySlug)
    {
        $category = Category::where('slug', $categorySlug)->where('status', 1)->firstOrFail();

        $products = Product::with(['subcategory:id,name,slug'])
            ->select(['id', 'title', 'slug', 'price', 'old_price', 'discount', 'warranty', 'product_image', 'quantity', 'subcategory_id'])
            ->where('status', 1)
            ->where('category_id', $category->id)
            ->orderBy('id', 'desc')
            ->get();

        return view('category', compact('products', 'category'));
    }

    public function subcategory($categorySlug, $subcategorySlug)
    {
        $category = Category::where('slug', $categorySlug)
            ->where('status', 1)
            ->firstOrFail();

        $subcategory = Subcategory::where('slug', $subcategorySlug)
            ->where('category_id', $category->id)
            ->where('status', 1)
            ->firstOrFail();

        $products = Product::where('status', 1)
            ->where('subcategory_id', $subcategory->id)
            ->select(['id', 'title', 'slug', 'price', 'old_price', 'discount', 'warranty', 'product_image', 'quantity'])
            ->orderBy('id', 'desc')
            ->get();

        return view('subcategory', compact('category', 'subcategory', 'products'));
    }

    public function latestProducts(){

        $latestProducts = Product::with('category:id,slug', 'subcategory:id,slug')
        ->select(['id', 'category_id', 'subcategory_id', 'title', 'slug', 'price', 'old_price', 'discount', 'warranty', 'product_image', 'quantity'])
        ->where('status', 1)->orderBy('id', 'desc')->get();
        return view('latest', compact('latestProducts'));
    }

    public function productDetails($categorySlug, $subcategorySlug, $productSlug)
    {
        $category = Category::where('slug', $categorySlug)->where('status', 1)->firstOrFail();

        $subcategory = Subcategory::where('slug', $subcategorySlug)
            ->where('category_id', $category->id)
            ->where('status', 1)
            ->firstOrFail();


        $product = Product::with(['brand:id,name'])->where('slug', $productSlug)
            ->where('category_id', $category->id)
            ->where('subcategory_id', $subcategory->id)
            ->where('status', 1)
            ->firstOrFail();


        $relProducts = Product::where('status', 1)
            ->where('category_id', $category->id)
            ->where('subcategory_id', $subcategory->id)
            ->where('id', '!=', $product->id)
            ->select(['id', 'title', 'slug', 'price', 'old_price', 'discount', 'warranty', 'product_image', 'quantity'])
            ->orderBy('id', 'desc')
            ->limit(4)
            ->get();


        return view('product', compact('product', 'category', 'subcategory', 'relProducts'));
    }

    public function search(Request $request)
    {
        $query = $request->input('q');

        if (!$query) {
            return redirect()->back()->with('error', 'Please enter a product name to search.');
        }

        $products = Product::with(['category', 'subcategory'])
            ->where(function ($q) use ($query) {
                $q->where('title', 'LIKE', "%{$query}%")
                    ->orWhere('slug', 'LIKE', "%{$query}%");
            })
            ->orWhereHas('category', function ($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%")
                    ->orWhere('slug', 'LIKE', "%{$query}%");
            })
            ->orWhereHas('subcategory', function ($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%")
                    ->orWhere('slug', 'LIKE', "%{$query}%");
            })
            ->get();


        return view('search', compact('products', 'query'));
    }

}
