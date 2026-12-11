<?php

namespace App\Providers;

use App\Services\CartService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as ViewInstance;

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
        Model::preventLazyLoading(! $this->app->isProduction());

        Paginator::defaultView('vendor.pagination.freshmart');
        Paginator::defaultSimpleView('vendor.pagination.freshmart');

        View::composer('components.layouts.store', function (ViewInstance $view): void {
            $view->with('cartCount', app(CartService::class)->count());
        });
    }
}
