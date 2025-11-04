<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Vendor;
use App\Models\Product;
use App\Models\Orderitem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Session;

class VendorController extends Controller
{
    public function register(){
        return view('vendor.register');
    }

    public function registerSave(Request $request)
    {

        $request->merge([
            'name' => trim($request->name),
            'email' => trim($request->email),
            'phone' => trim($request->phone),
            'address' => trim($request->address),
        ]);

        $request->validate([
            'name' => 'required|string|max:50',
            'email' => 'required|email|unique:vendors,email',
            'phone' => 'required|digits:11|unique:vendors,phone|regex:/^[0-9]+$/',
            'password' => 'required|min:6',
            'address' => 'required'
        ]);


        $vendor = Vendor::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'address' => $request->address,
        ]);

        return redirect()->route('vendor.login')->with('success', 'Registration successfully created. Your profile is under review. When admin approved then you can login. Thank you');
    }

    public function login(){
        return view('vendor.login');
    }

    public function loginSave(Request $request)
    {

        $request->merge(['phone' => trim($request->phone)]);

        $request->validate([
            'phone' => 'required|digits:11|regex:/^[0-9]+$/',
            'password' => 'required|min:6',
        ]);

        $vendor = Vendor::where('phone', $request->phone)->first();

        if (!$vendor) {
            return back()->withErrors(['phone' => 'Phone number not registered'])->withInput();
        }

        if (!Hash::check($request->password, $vendor->password)) {
            return back()->withErrors(['password' => 'Incorrect password'])->withInput();
        }

        if ($vendor->is_blocked !== 1) {
            return back()->with('danger', 'Your account is blocked. You can not login. Please contact with admin.');
        }


        if ($vendor->status !== 1) {
            return back()->with('error', 'Your account is pending. When admin approves, you can login.');
        }

        $sessionData = [
            'id' => $vendor->id,
            'name' => $vendor->name,
            'phone' => $vendor->phone,
        ];
        Session::put('vendor', $sessionData);

        if ($request->has('remember')) {
            Cookie::queue('vendor_remember', encrypt(json_encode($sessionData)), 60*24*7); // 7 days
        } else {
            Cookie::queue(Cookie::forget('vendor_remember'));
        }

        return redirect()->route('dashboard.vendor');
    }

    public function logoutGet()
    {
        return redirect()->route('vendor.login');
    }

    public function logout()
    {
        Session::forget('vendor');
        Cookie::queue(Cookie::forget('vendor_remember'));
        return redirect()->route('vendor.login')->with('success', 'Logged out successfully');
    }











    public function forget(){
        return view('vendor.forget');
    }











    public function index() {
        $vendor = Session::get('vendor');
        if (!$vendor) {
            return redirect()->route('vendor.login')->with('error', 'Please log in first.');
        }
        $vendorId = $vendor->id ?? $vendor['id'];



        $totalOrders = Orderitem::where('vendor_id', $vendorId)
            ->count();

        $totalSales = Orderitem::where('vendor_id', $vendorId)
            ->where('status', 'completed')
            ->sum('grand_total');

        $pendingOrders = Orderitem::where('vendor_id', $vendorId)
            ->where('status', 'pending')
            ->count();

        $processing = Orderitem::where('vendor_id', $vendorId)
            ->where('status', 'processing')
            ->count();

        $totalProducts = Product::where('vendor_id', $vendorId)->count();

        $completedOrders = Orderitem::where('vendor_id', $vendorId)
            ->where('status', 'completed')
            ->count();


        $orders = Orderitem::where('vendor_id', $vendorId)
                ->with('order:id,order_no,created_at')
                ->selectRaw('order_id, MAX(id) as id')
                ->groupBy('order_id')
                ->orderBy('id', 'desc')
                ->limit(4)
                ->get();

        $orders->map(function($item) use ($vendorId){

            $item->vendor_total = Orderitem::where('order_id', $item->order_id)
                ->where('vendor_id', $vendorId)
                ->sum('grand_total');

            $item->vendor_status = Orderitem::where('order_id', $item->order_id)
                ->where('vendor_id', $vendorId)
                ->latest('id')
                ->value('status');

            
            
        });

        return view('vendor.index', compact(
        'orders',
        'totalOrders',
            'totalSales',
            'pendingOrders',
            'totalProducts',
            'completedOrders',
            'processing',
        ));
    }

    public function orderVendor(){

    $vendor = Session::get('vendor');
    if (!$vendor) {
        return redirect()->route('vendor.login')->with('error', 'Please log in first.');
    }
    $vendorId = $vendor->id ?? $vendor['id'];

    $orders = Orderitem::where('vendor_id', $vendorId)
        ->with('order:id,order_no,created_at') // eager load order
        ->selectRaw('order_id, MAX(id) as id')  // use MAX(id) to preserve an item for status
        ->groupBy('order_id')
        ->orderBy('id', 'desc')
        ->get();

    // Calculate vendor totals for each order
    $orders->map(function ($item) use ($vendorId) {
        $item->vendor_total = Orderitem::where('order_id', $item->order_id)
            ->where('vendor_id', $vendorId)
            ->sum('grand_total');
        $item->vendor_status = Orderitem::where('order_id', $item->order_id)
            ->where('vendor_id', $vendorId)
            ->latest('id')
            ->value('status');
        return $item;
    });


        return view('vendor.order.view', compact('orders'));
    }

    public function detailOrderVendor($order_no)
    {
        $vendor = Session::get('vendor');

        if (!$vendor) {
            return redirect()->route('vendor.login')->with('error', 'Please log in first.');
        }

        $vendorId = $vendor->id ?? $vendor['id'];

        $order = Order::with([
            'billing:id,name,phone,email,address,city,country',
            'user:id',
        ])
        ->where('order_no', $order_no)
        ->first();

        if (!$order) {
            abort(404, 'Order not found');
        }

        $orderItems = Orderitem::with('product:id,title,product_image')
            ->where('order_id', $order->id)
            ->where('vendor_id', $vendorId)
            ->get();

        if ($orderItems->isEmpty()) {
            abort(403, 'You are not authorized to view this order.');
        }
        $subtotal = $orderItems->sum(function ($item) {
            return $item->price * $item->quantity;
        });
        $vendorShipping = Vendor::where('id', $vendorId)->value('shipping_charge') ?? 0;

        $total = $subtotal + $vendorShipping;

        return view('vendor.order.detail', compact('order', 'orderItems', 'subtotal', 'vendorShipping', 'total'));
    }

    public function updatePending(Request $request)
    {
        $orderiteam = Orderitem::find($request->id);

        if ($orderiteam) {
            $orderiteam->status = $request->status;
            $orderiteam->save();

            return response()->json(['status' => 'success', 'message' => 'Item status update pending to processing']);
        }

        return response()->json(['status' => 'error', 'message' => 'Order iteam not found']);
    }

    public function updateCancelled($id)
    {
        $orderitem = Orderitem::findOrFail($id);

        if (!$orderitem) {
            return redirect()->back()->with('error', 'Order item not found.');
        }

        $orderitem->status = 'cancelled';
        $orderitem->save();

        return redirect()->back()->with('success', 'Order has been cancelled successfully.');
    }

    public function updateCompleted(Request $request)
    {
        $orderitem = Orderitem::find($request->id);

        if ($orderitem) {
            $orderitem->status = $request->status;
            $orderitem->save();

            return response()->json(['status' => 'success', 'message' => 'Item status update processing to completed']);
        }

        return response()->json(['status' => 'error', 'message' => 'Order iteam not found']);
    }



}
