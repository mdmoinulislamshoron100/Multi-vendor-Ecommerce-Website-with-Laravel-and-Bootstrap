<?php

namespace App\Http\Controllers\Vendor;

use App\Models\Vendor;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class VenprofileController extends Controller
{
    public function editProfile(){
        $vendorId = session('vendor.id');
        $vendor = Vendor::where('id', $vendorId)->firstOrFail();
        return view('vendor.profile.edit', compact('vendor'));
    }

    public function updateProfile(Request $request, string $id)
    {

        $vendor = Vendor::findOrFail($id);

        $request->validate([
            'national_id'       => 'required|string|max:20|unique:vendors,national_id,' . $id,
            'business_name'     => 'required|string|max:255|unique:vendors,business_name,' . $id,
            'name'              => 'required|string|max:255|unique:vendors,name,' . $id,
            'email'             => 'required|email|unique:vendors,email,' . $id,
            'phone'             => 'required|string|max:20|unique:vendors,phone,' . $id,
            'profile_image'     => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'business_type'     => 'required|string',
            'business_category' => 'required|string|max:100',
            'bank_account'      => 'required|string|max:50',
            'payment_method'    => 'required|string',
            'shipping_charge'   => 'required|numeric|min:0',
        ], [
            'business_name.required' => 'Business name is required',
            'name.required'         => 'Name is required',
            'email.required'         => 'Email is required',
            'email.email'            => 'Enter a valid email address',
            'phone.required'         => 'Phone number is required',
            'business_type.required' => 'Select a business type',
            'business_category.required' => 'Enter a business category',
            'payment_method.required' => 'Select preferred payment method',
        ]);


        $path = null;
        
        if ($request->hasFile('profile_image')) {

            if ($vendor->profile_image && Storage::disk('public')->exists($vendor->profile_image)) {
                Storage::disk('public')->delete($vendor->profile_image);
            }

            $path = $request->file('profile_image')->store('profile_image', 'public');

        }

        $vendor->national_id       = $request->national_id;
        $vendor->business_name     = $request->business_name;
        $vendor->name              = $request->name;
        $vendor->email             = $request->email;
        $vendor->phone             = $request->phone;
        $vendor->profile_image     = $path;
        $vendor->business_type     = $request->business_type;
        $vendor->business_category = $request->business_category;
        $vendor->bank_account      = $request->bank_account;
        $vendor->payment_method    = $request->payment_method;
        $vendor->shipping_charge   = $request->shipping_charge;
        $vendor->save();

        $notification = [
            'message' => 'Profile updated successfully!',
            'alert-type' => 'success'
        ];
        return redirect()->back()->with($notification);
    }

}
