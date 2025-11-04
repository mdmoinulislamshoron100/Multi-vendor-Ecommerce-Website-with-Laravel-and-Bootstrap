<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Order;
use App\Models\Billing;
use App\Models\Product;
use App\Models\Orderitem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\RateLimiter;


class CartController extends Controller
{

    public function index()
    {
        // Get cart from session or empty array
        $cart = session()->get('cart', []);

        // Pass cart data to the view
        return view('cart.index', compact('cart'));
    }


    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);


        $productId = $request->product_id;
        $quantity = $request->quantity;

        $cart = session()->get('cart', []);

        $product = Product::with(['brand:id,name', 'vendor:id,business_name,shipping_charge'])
            ->where('status', 1)
            ->find($productId);

            
        if (!$product) {
            return response()->json([
                'status' => 'error',
                'message' => 'Product not found.'
            ]);
        }

        // Check stock quantity
        // If product already in cart, include current cart quantity
        $currentInCart = isset($cart[$productId]) ? $cart[$productId]['quantity'] : 0;
        $totalRequested = $currentInCart + $quantity;

        if ($totalRequested > $product->quantity) {
            return response()->json([
                'status' => 'error',
                'message' => 'We have only ' . $product->quantity . ' quantity available.'
            ]);
        }

        // Add or update cart
        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] += $quantity;
        } else {
        $cart[$productId] = [
            'id' => $product->id,
            'title' => $product->title,
            'price' => $product->price,
            'quantity' => $quantity,
            'image' => $product->product_image,
            'model' => $product->model ?? null,
            'size' => $product->size ?? null,
            'brand' => $product->brand->name ?? null,
            'vendor_id' => $product->vendor_id,
            'vendor_shipping' => $product->vendor->shipping_charge ?? 0,
        ];
        }

        session(['cart' => $cart]);

        return response()->json([
            'status' => 'success',
            'message' => 'Product added to cart!',
            'cart_count' => count($cart),
            'cart' => $cart
        ]);
    }


    public function calculateTotals()
    {
        $cart = session()->get('cart', []);
        $subtotal = 0;
        $shipping = 0;
        $vendorIds = [];

        foreach($cart as $item){
            $subtotal += $item['price'] * $item['quantity'];

            // Only count shipping once per vendor
            if(!in_array($item['vendor_id'], $vendorIds)){
                $shipping += $item['vendor_shipping'];
                $vendorIds[] = $item['vendor_id'];
            }
        }

        $total = $subtotal + $shipping;

        return response()->json([
            'subtotal' => number_format($subtotal, 2),
            'shipping' => number_format($shipping, 2),
            'total' => number_format($total, 2),
        ]);
    }

    
    public function update(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);


        $cart = session()->get('cart', []);

        if(isset($cart[$request->product_id])) {
            $product = Product::with('vendor')->findOrFail($request->product_id);

            if($request->quantity > $product->quantity){
                return response()->json([
                    'status' => 'error',
                    'message' => 'Only '.$product->quantity.' available in stock.'
                ]);
            }

            $cart[$request->product_id]['quantity'] = $request->quantity;
            // Update price (optional, frontend can calculate)
            $cart[$request->product_id]['price'] = $product->price;

            // Keep vendor info for shipping
            $cart[$request->product_id]['vendor_id'] = $product->vendor_id;
            $cart[$request->product_id]['vendor_shipping'] = $product->vendor->shipping_charge ?? 0;


            session()->put('cart', $cart);

            // Recalculate totals
            $subtotal = 0;
            $shipping = 0;
            $vendorIds = [];

            foreach ($cart as $item) {
                $subtotal += $item['price'] * $item['quantity'];

                if (!in_array($item['vendor_id'], $vendorIds)) {
                    $shipping += $item['vendor_shipping'];
                    $vendorIds[] = $item['vendor_id'];
                }
            }

            $total = $subtotal + $shipping;

            return response()->json([
                'status' => 'success',
                'message' => 'Cart updated successfully!',
                'cart' => $cart,
                'subtotal' => number_format($subtotal, 2),
                'shipping' => number_format($shipping, 2),
                'total' => number_format($total, 2),
            ]);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Item not found in cart.'
        ]);
    }


    public function remove(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id'
        ]);

        $cart = session()->get('cart', []);

        if(isset($cart[$request->product_id])) {
            unset($cart[$request->product_id]);
            session()->put('cart', $cart);

            // Recalculate totals after removal
            $subtotal = 0;
            $shipping = 0;
            $vendorIds = [];

            foreach ($cart as $item) {
                $subtotal += $item['price'] * $item['quantity'];

                if(!in_array($item['vendor_id'], $vendorIds)){
                    $shipping += $item['vendor_shipping'];
                    $vendorIds[] = $item['vendor_id'];
                }
            }

            $total = $subtotal + $shipping;

            return response()->json([
                'status' => 'success',
                'message' => 'Item removed from cart.',
                'cart_count' => count($cart),
                'subtotal' => number_format($subtotal, 2),
                'shipping' => number_format($shipping, 2),
                'total' => number_format($total, 2),
            ]);
        }
        return response()->json([
            'status' => 'error',
            'message' => 'Item not found in cart.'
        ]);
    }


    public function productCheckout(){
        return view('checkout');
    }


    public function sendOtp(Request $request)
    {
    $validator = Validator::make($request->all(), [
        'phone' => ['required', 'regex:/^(01)[3-9]\d{8}$/', 'max:11']
    ], [
        'phone.required' => 'Phone number is required.',
        'phone.regex' => 'Invalid Bangladesh phone number format.',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => 'error',
            'message' => $validator->errors()->first('phone')
        ], 422);
    }



    $phone = $request->input('phone');
    $ip = $request->ip();

    $key = "otp-send:{$phone}:{$ip}";
    if (RateLimiter::tooManyAttempts($key, 10)) {
        $seconds = RateLimiter::availableIn($key);
        return response()->json([
            'status' => 'error',
            'message' => 'Too many OTP requests. Please try again after ' . $seconds . ' seconds.'
        ], 429);
    }
    RateLimiter::hit($key, 600);


    $user = User::where('phone', $phone)->where('is_login', 1)->first();
    if ($user) {

        $billing_user = Billing::where('phone', $phone)
            ->where('user_id', $user->id)
            ->orderBy('id', 'desc')
            ->first();
            session(['billing_phone'=> $phone]);

        return response()->json([
            'status' => 'exists',
            'message' => 'User already logged in.',
            'billing_user' => $billing_user ? $billing_user : [],
            'country' => 'Bangladesh',
        ], 200);
    }


    $otp = random_int(100000, 999999);

    session([
        'otp' => $otp,
        'otp_phone' => $phone,
        'otp_expires' => now()->addMinutes(5),
    ]);


    return response()->json([
        'status' => 'success',
        'message' => 'OTP sent to your phone.',
        'otp' => $otp,
    ], 201);
        
    }

    public function verifyOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone' => 'required|regex:/^(01)[3-9]\d{8}$/',
            'otp' => 'required|digits:6'
        ], [
            'phone.required' => 'Phone is required',
            'otp.required' => 'OTP is required',
            'otp.digits' => 'OTP must be 6 digits'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first()
            ], 422);
        }

        $phone = $request->phone;
        $otp = $request->otp;


        if (!session()->has('otp') || !session()->has('otp_phone') || !session()->has('otp_expires')) {
            return response()->json([
                'status' => 'error',
                'message' => 'No OTP found. Please request a new one.'
            ], 400);
        }

        if (session('otp_phone') !== $phone) {
            return response()->json([
                'status' => 'error',
                'message' => 'Phone number mismatch.'
            ], 400);
        }

        if (now()->greaterThan(session('otp_expires'))) {
            return response()->json([
                'status' => 'error',
                'message' => 'OTP has expired. Please request a new one.'
            ], 400);
        }

        if ($otp != session('otp')) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid OTP.'
            ], 400);
        }

        session()->forget(['otp', 'otp_phone', 'otp_expires']);
        RateLimiter::clear("otp-send:{$request->phone}:{$request->ip()}");


        $user = User::updateOrCreate(
            ['phone' => $phone],
            ['is_login' => 1]
        );

        Auth::login($user);
        $request->session()->regenerate();

        $billing_user = Billing::where('phone', $phone)
            ->where('user_id', $user->id)
            ->orderBy('id', 'desc')
            ->first();

        session(['billing_phone'=> $phone]);
        return response()->json([
            'status' => 'success',
            'message' => 'OTP verified successfully!',
            'billing_user' => $billing_user ? $billing_user : [],
            'country' => 'Bangladesh',
            'csrf_token' => csrf_token(),
 
        ]);
    }


    public function checkoutPlaceOrder(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => ['required', 'regex:/^(01)[3-9]\d{8}$/'],
            'address' => 'required|string|max:500',
            'city' => 'required|string',
            'country' => 'required|string',
            'paymentMethod' => 'required|string|in:credit_card,cod,mobile_payment',
        ], [
            'name.required' => 'Name is required',
            'email.email' => 'Please enter a valid email address',
            'phone.required' => 'Phone number is required',
            'phone.regex' => 'Invalid Bangladesh phone number',
            'address.required' => 'Address is required',
            'city.required' => 'Please select your city',
            'country.required' => 'Please select your country',
            'paymentMethod.required' => 'Please select a payment method',
            'paymentMethod.in' => 'Invalid payment method selected',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()->first(),
            ], 422);
        }

        $validated = $validator->validated();


        if($validated['country'] !== 'Bangladesh'){
            return response()->json([
                'status' => 'error',
                'message' => 'Country is invalid',
            ]);  
        }

        if(session('billing_phone') !== $validated['phone']){
            return response()->json([
                'status' => 'error',
                'message' => 'Phone number is not correct',
            ]);
        }

        $existsUser = User::where('phone', $validated['phone'])->where('is_login', 1)->exists();

        if(!$existsUser){
            return response()->json([
                'status' => 'error',
                'message' => 'Your phone number is not registered',
            ]); 
        }
        $user = User::where('phone', $validated['phone'])->where('is_login', 1)->first();
        $cart = session()->get('cart', []);

        if ($user && !empty($cart)) {

            $billing = Billing::create([
                'user_id' => $user->id,
                'phone' => $validated['phone'],
                'name' => $validated['name'],
                'email' => $validated['email'] ?? null,
                'address' => $validated['address'],
                'city' => $validated['city'],
                'country' => $validated['country'],
            ]);

            $subtotal = 0;
            $shipping = 0;
            $vendorIds = [];

            foreach($cart as $item){
                $subtotal += $item['price'] * $item['quantity'];

                if(!in_array($item['vendor_id'], $vendorIds)){
                    $shipping += $item['vendor_shipping'];
                    $vendorIds[] = $item['vendor_id'];
                }
            }

            $total = $subtotal + $shipping;

            $order = Order::create([
                'user_id' => $billing->user_id,
                'billing_id' => $billing->id,
                'order_no' => 'ORD' . time(),
                'payment_mode' => $validated['paymentMethod'],
                'grand_total' => $subtotal,
                'shipping_charge' => $shipping,
                'total' => $total,
            ]);

            foreach($cart as $item){
                $product = Product::with(['category:id,commission'])
                ->select('id', 'category_id', 'quantity')
                ->find($item['id']);
                $commissionRate = $product->category->commission ?? 0;
                $grandTotal = $item['price'] * $item['quantity'];
                $commissionAmount = $grandTotal * ($commissionRate / 100);
                $vendorEarning = $grandTotal - $commissionAmount;

                Orderitem::create([
                    'order_id'        => $order->id,
                    'product_id'      => $item['id'],
                    'vendor_id'       => $item['vendor_id'],
                    'title'           => $item['title'],
                    'price'           => $item['price'],
                    'quantity'        => $item['quantity'],
                    'grand_total'     => $grandTotal,
                    'total'           => $grandTotal,
                    'commission_rate' => $commissionRate,
                    'commission_amount'=> $commissionAmount,
                    'vendor_earning'  => $vendorEarning,
                    'status'          => 'pending',
                ]);
                $product->decrement('quantity', $item['quantity']);

            }

            session()->forget(['cart']);
            session()->forget(['billing_phone']);

            return response()->json([
                'status' => 'success',
                'message' => 'Order placed successfully.!',
                'redirect_url' => route('checkout.show'),
            ]);

        }

        return response()->json([
            'status' => 'error',
            'message' => 'Order not placed something wrong.!',
        ]);


    }


    
}

