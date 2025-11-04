<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Billing;
use App\Models\Orderitem;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function login(){
        return view('admin.login');
    }

    public function index(){
        $totalOrders = Order::where('status', 'completed')->count();
        $totalCommission = Orderitem::where('status', 'completed')->sum('commission_amount');
        $totalUsers = User::count();
        $totalVendors = Vendor::where('status',1)->where('is_blocked', 1)->count();
        $orders = Order::with('billing:id,name,phone', 'orderitems:id,order_id,commission_amount')->select(['id', 'user_id', 'billing_id', 'order_no', 'status', 'grand_total', 'created_at'])->latest()->limit(5)->get();
        return view('admin.index', compact(
            'totalOrders',
            'totalCommission',
            'totalUsers',
            'totalVendors',
            'orders'
        ));
    }







    public function ordersAdmin(){
        $orders = Order::with('billing:id,name,phone', 'orderitems:id,order_id,commission_amount')->select(['id', 'user_id', 'billing_id', 'order_no', 'status', 'grand_total', 'created_at'])->latest()->get();
        return view('admin.orders.view', compact('orders'));
    }


    public function detailOrdersAdmin($id)
    {
        $order = Order::with([
            'billing',
            'orderitems' => function ($q) {
                $q->select('id', 'order_id', 'product_id', 'vendor_id', 'title', 'quantity', 'price', 'grand_total', 'status');
            },
            'orderitems.product'
        ])
        ->select('id', 'user_id', 'billing_id', 'order_no', 'status', 'grand_total', 'shipping_charge', 'total', 'created_at')
        ->findOrFail($id);

        return view('admin.orders.detail', compact('order'));
    }

}
