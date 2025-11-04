<?php

use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\FooterController;
use App\Http\Controllers\Admin\ManagevendorController;
use App\Http\Controllers\Admin\SubcategoryController;
use App\Http\Controllers\Vendor\ProductController;
use App\Http\Controllers\Vendor\VenprofileController;
use App\Http\Middleware\ValidVendor;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\RedirectVendor;
use App\Http\Controllers\CartController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\ProductController as ProductFrontendController;
use App\Http\Middleware\RedirectUser;
use App\Http\Middleware\ValidUser;

Route::get('/', [HomeController::class, 'index']);
Route::get('/category/{categorySlug}', [ProductFrontendController::class, 'category'])->name('category.show');
Route::get('/category/{categorySlug}/{subcategorySlug}', [ProductFrontendController::class, 'subcategory'])->name('subcategory.show');
Route::get('/category/{category}/{subcategory}/{productSlug}', [ProductFrontendController::class, 'productDetails'])->name('product.details');
Route::get('/latest-products', [ProductFrontendController::class, 'latestProducts'])->name('latest.products');
Route::get('/search', [ProductFrontendController::class, 'search'])->name('products.search');


Route::prefix('cart')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('cart.index');
    Route::post('/add', [CartController::class, 'add'])->name('cart.add');
    Route::post('/update', [CartController::class, 'update'])->name('cart.update');
    Route::post('/remove', [CartController::class, 'remove'])->name('cart.remove');
    Route::get('/calculate-totals', [CartController::class, 'calculateTotals'])->name('cart.calculateTotals');
});

Route::get('/cart/checkout', [CartController::class, 'productCheckout'])->name('checkout.show');
Route::post('/cart/place-order', [CartController::class, 'checkoutPlaceOrder'])->name('checkout.placeOrder');

Route::post('/send-otp', [CartController::class, 'sendOtp'])->name('otp.checkout');
Route::post('/verify-otp', [CartController::class, 'verifyOtp'])->name('otp.verify');










// User Route Start
Route::middleware(RedirectUser::class)->group(function(){

    Route::get('/user/login', [UserController::class, 'loginUser'])->name('login.user');
    Route::post('/login/check-user', [UserController::class, 'sendOtp'])->name('login.check.user');
    Route::post('/login/verify-otp', [UserController::class, 'verifyOtp'])->name('login.verify.otp');
    Route::get('/user/logout', [UserController::class, 'logoutUserGet']);

});

Route::middleware(ValidUser::class)->group(function(){

    Route::post('/user/logout', [UserController::class, 'logoutUser'])->name('logout.user');
    Route::get('/user', [UserController::class, 'index'])->name('dashboard.user');
    Route::get('/user/order-history', [UserController::class, 'orderHistory'])->name('order.history.user');
    Route::get('/user/order-history/{order_no}', [UserController::class, 'orderDetails'])->name('order.details.user');

});


//User Route End








//Vendor Route Start

Route::middleware(RedirectVendor::class)->group(function(){

    Route::get('/vendor/register', [VendorController::class, 'register'])->name('vendor.register');
    Route::post('/vendor/register', [VendorController::class, 'registerSave'])->name('vendor.registerSave');
    Route::get('/vendor/login', [VendorController::class, 'login'])->name('vendor.login');
    Route::post('/vendor/login', [VendorController::class, 'loginSave'])->name('vendor.loginSave');
    Route::get('/vendor/logout', [VendorController::class, 'logoutGet']);
    Route::get('/vendor/forget-password', [VendorController::class, 'forget'])->name('vendor.forget.password');

});

Route::middleware(ValidVendor::class)->group(function(){

    Route::get('/vendor', [VendorController::class, 'index'])->name('dashboard.vendor');
    Route::resource('/vendor/product', ProductController::class)->except('show');
    Route::get('/vendor/product/get-subcategories/{category_id}', [ProductController::class, 'getSubcategories']);
    Route::get('/vendor/orders', [VendorController::class, 'orderVendor'])->name('orders.vendor');
    Route::get('/vendor/orders/detail/{order_no}', [VendorController::class, 'detailOrderVendor'])->name('detail.orders.vendor');
    Route::post('/order/update-pending', [VendorController::class, 'updatePending'])->name('order.updatePending');
    Route::get('/order/update-cancelled/{id}', [VendorController::class, 'updateCancelled'])->name('order.updateCancelled');
    Route::post('/order/update-completed', [VendorController::class, 'updateCompleted'])->name('order.updateCompleted');




    Route::get('/vendor/profile', [VenprofileController::class, 'editProfile'])->name('profile.vendor');
    Route::put('/vendor/profile/{id}', [VenprofileController::class, 'updateProfile'])->name('update.profile.vendor');
    Route::post('/vendor/logout', [VendorController::class, 'logout'])->name('vendor.logout');

});

//Vendor Route end








//Admin Route start

Route::get('/admin/login', [AdminController::class, 'login'])->name('admin.login');
Route::get('/admin', [AdminController::class, 'index'])->name('dashboard.admin');




Route::resource('admin/category', CategoryController::class)->except('show');
Route::put('/update-category-home', [CategoryController::class, 'toggleShowHome'])
    ->name('category.update.home');
Route::resource('admin/subcategory', SubcategoryController::class)->except('show');
Route::resource('admin/brand', BrandController::class)->except('show');
Route::resource('admin/banner', BannerController::class)->except('show', 'edit');
Route::get('/admin/footer',[FooterController::class, 'edit'])->name('footer.edit');
Route::put('/admin/footer',[FooterController::class, 'update'])->name('footer.update');
Route::get('/admin/manage-vendors', [ManagevendorController::class, 'ManageVendors'])->name('manage.vendor.admin');
Route::put('/verify-vendor', [ManagevendorController::class, 'VerifyVendor'])->name('verify.vendor');
Route::put('/block-status', [ManagevendorController::class, 'blockStatus'])->name('blockstatus.vendor');
Route::get('/admin/orders', [AdminController::class, 'ordersAdmin'])->name('orders.admin');
Route::get('/admin/orders/detail/{id}', [AdminController::class, 'detailOrdersAdmin'])->name('detail.orders.admin');



//Admin Route end