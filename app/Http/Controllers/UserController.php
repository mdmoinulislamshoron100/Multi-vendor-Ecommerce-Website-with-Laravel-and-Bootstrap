<?php

namespace App\Http\Controllers;

use App\Models\Billing;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{

    public function loginUser(){
        return view('user.login');
    }

    public function sendOtp(Request $request)    {

        $validator = Validator::make($request->all(), [
            'phone' => ['required', 'regex:/^(01)[3-9]\d{8}$/', 'max:11']
        ], [
            'phone.required' => 'Phone number is required.',
            'phone.regex' => 'Invalid Bangladesh phone number format.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()->first(),
            ], 422);
        }

        $validated = $validator->validated();

        $user = User::where('phone', $validated['phone'])->first();

        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'No user found with this phone number.',
            ]);
        }

        $phone = $validated['phone'];
        $ip = $request->ip();

        $key = "otp-send:{$phone}:{$ip}";
        if (RateLimiter::tooManyAttempts($key, 2)) {
            $seconds = RateLimiter::availableIn($key);
            return response()->json([
                'status' => 'error',
                'message' => 'Too many OTP requests. Please try again after ' . $seconds . ' seconds.'
            ], 429);
        }
        RateLimiter::hit($key, 60);

        $otp = rand(100000, 999999);

        session([
            'otp' => $otp,
            'otp_phone' => $user->phone,
            'otp_expires' => now()->addMinutes(5)
        ]);

        return response()->json([
            'status' => 'success',
            'otp' => $otp,
            'message' => 'OTP sent to your phone.'
        ], 201);
    }


    public function verifyOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone' => 'required|regex:/^(01)[3-9]\d{8}$/',
            'otp' => 'required|digits:6'
        ], [
            'phone.required' => 'Phone number is required',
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
            session()->forget(['otp', 'otp_phone', 'otp_expires']);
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

        $user = User::where('phone', $phone)->first();

        $user->update(['is_login' => 1]);

        Auth::login($user);

        $request->session()->regenerate();

        return response()->json([
            'status' => 'success',
            'redirect_url' => route('dashboard.user'),
        ]);
    }

    public function logoutUserGet(){
        return abort(404);
    }

    
    public function logoutUser(Request $request)
    {
        $user = Auth::user();
        if ($user && $user->is_login === 1) {
            $user->is_login = 0;
            $user->save();
        }
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login.user')->with('warning', 'Logout Successfully');

    }


    public function index(){
        $id = Auth::user()->id;
        $orders = Order::where('user_id', $id)->orderBy('id', 'desc')->limit(2)->get();
        return view('user.index', compact('orders'));
    }

    public function orderHistory(){
        $id = Auth::user()->id;
        $orders = Order::where('user_id', $id)->orderBy('id', 'desc')->get();
        return view('user.orderhistory', compact('orders'));
    }

    public function orderDetails($order_no){

        $id = Auth::user()->id;
        $order = Order::with(['orderitems.product', 'billing:id,user_id,name,email,address,city,country,phone'])
                ->with(['orderitems:id,order_id,product_id,price,quantity,total'])
                ->where('order_no', $order_no)
                ->where('user_id', $id)->firstOrFail();

        return view('user.orderdetails', compact('order'));

    }


}
