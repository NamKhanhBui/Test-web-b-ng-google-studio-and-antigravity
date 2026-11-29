<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Order;
use App\Services\CartService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        Schema::defaultStringLength(191);
        Paginator::useTailwind();

        View::composer('layouts.app', function ($view) {
            try {
                $cartCount = app(CartService::class)->getTotalQuantity();
                $navCategories = Category::active()->orderBy('sort_order')->get();
            } catch (\Throwable $e) {
                $cartCount = 0;
                $navCategories = collect();
            }

            $view->with('cartItemCount', $cartCount);
            $view->with('navCategories', $navCategories);
        });

        View::composer('layouts.admin', function ($view) {
            try {
                $pendingOrdersCount = Order::where('status', Order::STATUS_PENDING)->count();
            } catch (\Throwable $e) {
                $pendingOrdersCount = 0;
            }

            $view->with('adminPendingOrdersCount', $pendingOrdersCount);
        });
    }
}
