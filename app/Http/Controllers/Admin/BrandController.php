<?php

namespace App\Http\Controllers\Admin;

use App\Models\Brand;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class BrandController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $brands = Brand::latest()->get();
        return view('admin.brand.index', compact('brands'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.brand.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->merge([
            'name' => trim($request->name),
            'status' => trim($request->status),
        ]);

        $request->validate([
            'name' => 'required|string|max:150|unique:brands,name',
            'status' => 'required|in:0,1'
        ]);

        Brand::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'status' => $request->status
        ]);

        $notification = [
            'message' => 'Brand created successfully!',
            'alert-type' => 'success'
        ];

        return redirect()->route('brand.index')->with($notification);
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
        $brand = Brand::findOrFail($id);
        return view('admin.brand.edit', compact('brand'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $brand = Brand::findOrFail($id);

        $request->merge([
            'name' => trim($request->name),
            'status' => trim($request->status),
        ]);

        $request->validate([
            'name' => 'required|string|max:150|unique:brands,name,' . $brand->id,
            'status' => 'required|in:0,1'
        ]);

        $brand->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'status' => $request->status
        ]);

        $notification = [
            'message' => 'Brand updated successfully!',
            'alert-type' => 'success'
        ];

        return redirect()->route('brand.index')->with($notification);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $brand = Brand::findOrFail($id);
        $brand->delete();

        $notification = [
            'message' => 'Brand deleted successfully!',
            'alert-type' => 'success'
        ];

        return redirect()->route('brand.index')->with($notification);
    }
}
