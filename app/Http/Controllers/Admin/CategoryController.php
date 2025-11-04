<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::latest()->get();
        return view('admin.category.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->merge([
            'name' => trim($request->name),
            'commission' => trim($request->commission),
            'status' => trim($request->status),
        ]);

        $request->validate([
            'name' => 'required|string|max:50|unique:categories,name',
            'commission' => 'required|numeric|min:0|max:100',
            'status' => 'required|in:0,1'
        ]);

        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'commission' => $request->commission,
            'status' => $request->status
        ]);

        $notification = [
            'message' => 'Category created successfully!',
            'alert-type' => 'success'
        ];

        return redirect()->route('category.index')->with($notification);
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
        $category = Category::findOrFail($id);
        return view('admin.category.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $category = Category::findOrFail($id);

        $request->merge([
            'name' => trim($request->name),
            'commission' => trim($request->commission),
            'status' => trim($request->status),
        ]);

        $request->validate([
            'name' => 'required|string|max:50|unique:categories,name,' . $category->id,
            'commission' => 'required|numeric|min:0|max:100',
            'status' => 'required|in:0,1'
        ]);

        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'commission' => $request->commission,
            'status' => $request->status
        ]);

        $notification = [
            'message' => 'Category updated successfully!',
            'alert-type' => 'success'
        ];

        return redirect()->route('category.index')->with($notification);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        $notification = [
            'message' => 'Category deleted successfully!',
            'alert-type' => 'success'
        ];

        return redirect()->route('category.index')->with($notification);
    }



    
    public function toggleShowHome(Request $request)
    {

        $request->validate([
            'id' => 'required|exists:categories,id',
            'show_home' => 'required|in:0,1'
        ]);

        $category = Category::findOrFail($request->id);
        $category->show_home = $request->show_home;
        $category->save();

        if ($request->show_home == 1) {
            return response()->json(['status' => 1, 'message' => 'Category will now show on homepage!']);
        } else {
            return response()->json(['status' => 0, 'message' => 'Category hidden from homepage!']);
        }
    }



}
