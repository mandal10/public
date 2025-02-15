<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Observers\InventoryObserver;
use App\Models\Inventory;
use App\Observers\OrderObserver;
use App\Models\Order;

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
        Inventory::observe(InventoryObserver::class);
        Order::observe(OrderObserver::class);
    }
}
