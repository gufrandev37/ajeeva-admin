<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
use App\Models\Product;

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
        // Pagination
        Paginator::useBootstrap();

        // Global Sidebar Filters
        View::composer('*', function ($view) {

            // avoid crash if table doesn't exist yet
            if (!Schema::hasTable('products')) {
                return;
            }

            $metals = Product::select('metal')
                ->whereNotNull('metal')
                ->distinct()
                ->pluck('metal');

            $purities = Product::select('purity')
                ->whereNotNull('purity')
                ->distinct()
                ->pluck('purity');

            // only if columns exist
            $stones = Schema::hasColumn('products', 'stones')
                ? Product::select('stones')->whereNotNull('stones')->distinct()->pluck('stones')
                : collect();

            $sizes = Schema::hasColumn('products', 'size')
                ? Product::select('size')->whereNotNull('size')->distinct()->pluck('size')
                : collect();

            $view->with([
                'metals' => $metals,
                'purities' => $purities,
                'stones' => $stones,
                'sizes' => $sizes,
            ]);
        });
    }
}