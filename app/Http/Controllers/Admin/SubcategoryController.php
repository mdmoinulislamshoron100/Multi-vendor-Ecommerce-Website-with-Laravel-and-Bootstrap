<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SubcategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $subcategories = Subcategory::with('category:id,name,commission')->latest()->get();
        return view('admin.subcategory.index', compact('subcategories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::where('status', 1)->select('id', 'name')->orderBy('id', 'desc')->get();
        return view('admin.subcategory.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->merge([
            'category_id' => trim($request->category),
            'name' => trim($request->name),
            'status' => trim($request->status),
        ]);

        $request->validate([
            'category' => 'required|exists:categories,id',
            'name' => 'required|string|max:150|unique:subcategories,name',
            'status' => 'required|in:0,1'
        ]);

        Subcategory::create([
            'category_id' => $request->category,
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'status' => $request->status
        ]);

        return redirect()->route('subcategory.index')->with([
            'message' => 'Subcategory created successfully!',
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
        $subcategory = Subcategory::findOrFail($id);
        $categories = Category::where('status', 1)->select('id', 'name')->orderBy('id', 'desc')->get();
        return view('admin.subcategory.edit', compact(['subcategory', 'categories']));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $subcategory = Subcategory::findOrFail($id);

        $request->merge([
            'name' => trim($request->name),
            'category_id' => trim($request->category),
            'status' => trim($request->status),
        ]);

        $request->validate([
            'category' => 'required|exists:categories,id',
            'name' => 'required|string|max:150|unique:subcategories,name,' . $id,
            'status' => 'required|in:0,1'
        ]);

        $subcategory->update([
            'category_id' => $request->category,
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'status' => $request->status
        ]);

        return redirect()->route('subcategory.index')->with([
            'message' => 'Subcategory updated successfully!',
            'alert-type' => 'success'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $subcategory = Subcategory::findOrFail($id);
        $subcategory->delete();

        $notification = [
            'message' => 'Subcategory deleted successfully!',
            'alert-type' => 'success'
        ];

        return redirect()->route('subcategory.index')->with($notification);
    }
}
