<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Setting;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Model::shouldBeStrict(! $this->app->isProduction());
        Paginator::defaultView('vendor.pagination.shop');
        Paginator::defaultSimpleView('vendor.pagination.shop');

        // Data the storefront navbar and footer need on every page.
        View::composer('partials.navbar', fn ($view) => $view->with(
            'navCategories', Category::query()->active()->withTranslation()->get(),
        ));
        View::composer('partials.footer', fn ($view) => $view->with('shopSettings', Setting::allCached()));
    }
}
