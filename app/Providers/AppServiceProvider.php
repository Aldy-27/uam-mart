<?php

namespace App\Providers;

use App\Models\LowStockNotification;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as BladeView;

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
        Paginator::useBootstrapFive();

        View::composer('layouts.app', function (BladeView $view): void {
            $activeLowStockCount = 0;

            if (Schema::hasTable('low_stock_notifications')) {
                $activeLowStockCount = LowStockNotification::query()->active()->count();
            }

            $view->with('activeLowStockCount', $activeLowStockCount);
        });
    }
}
