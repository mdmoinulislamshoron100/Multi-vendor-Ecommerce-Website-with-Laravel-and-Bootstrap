<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use Illuminate\Http\Request;

class ManagevendorController extends Controller
{
    public function ManageVendors(){
        $vendors = Vendor::select(['id', 'name', 'email', 'phone', 'address', 'status', 'is_blocked'])->latest()->get();
        return view('admin.managevendors', compact('vendors'));
    }


    public function VerifyVendor(Request $request){
        $request->validate([
            'id' => 'required|exists:vendors,id',
            'status' => 'required|in:0,1'
        ]);
        $vendor = Vendor::findOrFail($request->id);
        $vendor->status = $request->status;
        $vendor->save();

        if ($request->status == 1) {
            return response()->json(['status' => 1, 'message' => 'Vendor allowing to login!']);
        } else {
            return response()->json(['status' => 0, 'message' => 'Vendor now is unverified!']);
        }

    }
    public function blockStatus(Request $request)
    {
        $vendor = Vendor::findOrFail($request->id);
        $vendor->is_blocked = $vendor->is_blocked == 1 ? 0 : 1;
        $vendor->save();

        return response()->json([
            'status' => true,
            'is_blocked' => $vendor->is_blocked,
            'message' => $vendor->is_blocked == 1 
                ? 'Vendor Unblocked Successfully' 
                : 'Vendor Blocked Successfully'
        ]);
    }
}
