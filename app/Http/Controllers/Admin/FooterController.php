<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Footer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FooterController extends Controller
{
    public function edit(){
        $footer = Footer::first();
        return view('admin.footer', compact('footer'));
    }

    public function update(Request $request)
    {
        $footer = Footer::firstOrFail();

        // ✅ Validation
        $validated = $request->validate([
            'title'       => 'required|string|max:10',
            'description' => 'required|string|max:255',
            'phone1'      => 'required|string|max:20',
            'phone2'      => 'nullable|string|max:20',
            'email'       => 'required|email|max:100',
            'location'    => 'required|string|max:255',
            'facebook'    => 'required|url|max:255',
            'whatsapp'    => 'required|url|max:255',
            'twitter'     => 'nullable|url|max:255',
            'instagram'   => 'nullable|url|max:255',
            'youtube'     => 'nullable|url|max:255',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $validated = array_map(function ($value) {
            return is_string($value) ? trim($value) : $value;
        }, $validated);


        if ($request->hasFile('image')) {


            if ($footer->image && Storage::disk('public')->exists($footer->image)) {
                Storage::disk('public')->delete($footer->image);
            }


            $validated['image'] = $request->file('image')->store('footer_images', 'public');
        }


        $footer->update($validated);


        return redirect()->back()->with([
            'message' => 'Footer updated successfully!',
            'alert-type' => 'success'
        ]);
    }


}
