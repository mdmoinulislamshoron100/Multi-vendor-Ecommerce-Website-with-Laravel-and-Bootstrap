<?php

namespace App\Http\Controllers\Vendor;

use App\Models\Brand;
use App\Models\Product;
use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $vendorId = session('vendor.id');
        $products = Product::select(['id', 'category_id', 'subcategory_id', 'title', 'price', 'quantity', 'status', 'product_image', 'created_at'])->with('category:id,name')->with('subcategory:id,name')->where('vendor_id', $vendorId)
                            ->orderBy('id', 'desc')
                            ->get();

        return view('vendor.product.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::where('status', 1)->orderBy('name')->get();
        $brands = Brand::where('status', 1)->orderBy('name')->get();
        return view('vendor.product.create', compact(['categories', 'brands']));
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'subcategory_id' => 'required|exists:subcategories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'quantity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'old_price' => 'nullable|numeric|min:0',
            'description' => 'required|string',
            'model' => 'nullable|string|max:255',
            'size' => 'nullable|string|max:255',
            'warranty' => 'nullable|string|max:255',
            'additional_description' => 'nullable|string',
            'status' => 'required|in:0,1',
            'product_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        $data = $validated;
        $data['vendor_id'] = session('vendor.id');
        $baseSlug = Str::slug($request->title);
        $slug = $baseSlug;
        $i = 1;
        while (Product::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $i++;
        }
        $data['slug'] = $slug;


        if ($request->old_price && $request->old_price > $request->price) {
            $data['discount'] = round((($request->old_price - $request->price) / $request->old_price) * 100);
        } else {
            $data['discount'] = 0;
        }


        if ($request->hasFile('product_image')) {
            $image = $request->file('product_image');
            $manager = new ImageManager(new Driver());

            $imageName = time() . '_' . Str::random(8) . '.' . $image->getClientOriginalExtension();
            $imagePath = 'product_images/' . $imageName;

            $img = $manager->read($image);
            $img->resize(612, 420);
            Storage::disk('public')->put($imagePath, (string) $img->encode());

            $data['product_image'] = $imagePath;
        }

        Product::create($data);

        return redirect()->route('product.index')->with([
            'message' => 'Product created successfully!',
            'alert-type' => 'success'
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $vendorId = session('vendor.id');

        $product = Product::where('id', $id)
                        ->where('vendor_id', $vendorId)
                        ->firstOrFail();

        $categories = Category::where('status', 1)->orderBy('name')->get();
        $brands = Brand::where('status', 1)->orderBy('name')->get();

        return view('vendor.product.edit', compact('product', 'categories', 'brands'));
    }


    /**
     * Update the specified resource in storage.
     */



    public function update(Request $request, string $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'subcategory_id' => 'required|exists:subcategories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'quantity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'old_price' => 'nullable|numeric|min:0',
            'description' => 'required|string',
            'model' => 'nullable|string|max:255',
            'size' => 'nullable|string|max:255',
            'warranty' => 'nullable|string|max:255',
            'additional_description' => 'nullable|string',
            'status' => 'required|in:0,1',
            'product_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        $data = $validated;
        $data['vendor_id'] = session('vendor.id');

        if ($request->title !== $product->title) {
            $baseSlug = Str::slug($request->title);
            $slug = $baseSlug;
            $i = 1;
            while (Product::where('slug', $slug)->where('id', '!=', $product->id)->exists()) {
                $slug = $baseSlug . '-' . $i++;
            }
            $data['slug'] = $slug;
        } else {
            $data['slug'] = $product->slug;
        }


        if (!empty($request->old_price) && $request->old_price > $request->price) {
            $data['discount'] = round((($request->old_price - $request->price) / $request->old_price) * 100);
        } else {
            $data['discount'] = 0;
        }


        if ($request->hasFile('product_image')) {

            if ($product->product_image && Storage::disk('public')->exists($product->product_image)) {
                Storage::disk('public')->delete($product->product_image);
            }

            $image = $request->file('product_image');
            $manager = new ImageManager(new Driver());

            $imageName = time() . '_' . Str::random(8) . '.' . $image->getClientOriginalExtension();
            $imagePath = 'product_images/' . $imageName;

            $img = $manager->read($image);
            $img->resize(612, 420);
            Storage::disk('public')->put($imagePath, (string) $img->encode());

            $data['product_image'] = $imagePath;
        }

        $product->update($data);

        return redirect()->route('product.index')->with([
            'message' => 'Product updated successfully!',
            'alert-type' => 'success'
        ]);
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $vendorId = session('vendor.id');

        $product = Product::where('id', $id)
                        ->where('vendor_id', $vendorId)
                        ->firstOrFail();

        if ($product->product_image && Storage::disk('public')->exists($product->product_image)) {
            Storage::disk('public')->delete($product->product_image);
        }

        $product->delete();

        $notification = [
            'message' => 'Product deleted successfully!',
            'alert-type' => 'success'
        ];

        return redirect()->route('product.index')->with($notification);
    }


    public function getSubcategories($category_id)
    {
        $subcategories = Subcategory::where('category_id', $category_id)
            ->select('id', 'name')
            ->orderBy('name', 'asc')
            ->get();

        return response()->json($subcategories);
    }


}
