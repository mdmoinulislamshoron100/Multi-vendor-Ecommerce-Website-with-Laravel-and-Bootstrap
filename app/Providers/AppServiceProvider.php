<?php

namespace App\Providers;
use App\Models\Category;
use App\Models\Footer;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {

        if(Schema::hasTable('categories')){
            View::share('navCategories', Category::with(['subcategories' => function($query){
                $query->where('status', 1);
            }])
            ->where('show_home', 1)->where('status', 1)->latest()->get());
        }
        if(Schema::hasTable('footers')){
            View::share('footer', Footer::firstOrFail());
        }
        if(Schema::hasTable('categories')){
            View::share('footerCategories', Category::where('status', 1)->latest()->get());
        }

        View::composer('*', function($view) {
            $cart = session()->get('cart', []);
            $cart_count = count($cart);
            $view->with('cart_count', $cart_count);
        });

    }
}
