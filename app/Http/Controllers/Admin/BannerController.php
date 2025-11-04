<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Banner;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Str;


class BannerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $banners = Banner::latest()->get();
        return view('admin.banner.index', compact('banners'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.banner.create');
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {
        $request->validate([
            'banner_image' => 'required|image|mimes:jpeg,png,jpg,webp|max:5000',
            'alt_text'     => 'nullable|string|max:255'
        ]);

        if ($request->hasFile('banner_image')) {

            $image = $request->file('banner_image');
            $manager = new ImageManager(new Driver());

            $imageName = time() . '_' . Str::random(8) . '.' . $image->getClientOriginalExtension();
            $path = public_path('banner_images/' . $imageName);

            $img = $manager->read($image);
            $img->resize(1200, 600)->save($path);
        }

            $banner = new Banner();
            $banner->banner_image = 'banner_images/' . $imageName;
            $banner->alt_text = trim($request->alt_text);
            $banner->status = 1;
            $banner->save();

        $notification = [
            'message' => 'Banner added successfully!',
            'alert-type' => 'success'
        ];

        return redirect()->route('banner.index')->with($notification);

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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $banner = Banner::findOrFail($id);
        $banner->status = $request->has('status') ? 1 : 0;
        $banner->save();

        if($banner->status === 1){
            $notification = [
                'message' => 'Banner Active successfully!',
                'alert-type' => 'success'
            ];
        }else{
            $notification = [
                'message' => 'Banner disabled successfully!',
                'alert-type' => 'warning'
            ];
        }

        return redirect()->route('banner.index')->with($notification);


    }


    /**
     * Remove the specified resource from storage.
     */

    public function destroy(string $id)
    {
        $banner = Banner::findOrFail($id);

        if ($banner->banner_image && file_exists(public_path($banner->banner_image))) {
            unlink(public_path($banner->banner_image));
        }

        $banner->delete();

        $notification = [
            'message' => 'Banner deleted successfully!',
            'alert-type' => 'success'
        ];

        return redirect()->route('banner.index')->with($notification);
    }


}
