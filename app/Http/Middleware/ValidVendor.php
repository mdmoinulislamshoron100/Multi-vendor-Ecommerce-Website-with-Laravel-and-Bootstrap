<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class ValidVendor
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        $vendorData = null;

        if (Session::has('vendor')) {
            $vendorData = Session::get('vendor');
        } 

        elseif ($cookie = Cookie::get('vendor_remember')) {
            $vendorData = json_decode(decrypt($cookie), true);
            Session::put('vendor', $vendorData);
        }

        if ($vendorData) {
            $vendor = Vendor::find($vendorData['id']);

            if (!$vendor) {
                Session::forget('vendor');
                Cookie::queue(Cookie::forget('vendor_remember'));
                return redirect()->route('vendor.login')->with('error', 'Vendor not found.');
            }

            if ($vendor->status !== 1) {
                Session::forget('vendor');
                Cookie::queue(Cookie::forget('vendor_remember'));
                return redirect()->route('vendor.login')
                    ->with('error', 'Your account is pending. You can login after admin approval.');
            }

            if ($vendor->is_blocked !== 1) {
                Session::forget('vendor');
                Cookie::queue(Cookie::forget('vendor_remember'));
                return redirect()->route('vendor.login')
                    ->with('danger', "Your account is blocked. You can not login. Please contact with admin.");
            }

            return $next($request);
        }

        abort(404);
    }
    
}
