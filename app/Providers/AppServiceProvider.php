<?php

namespace App\Providers;
use App\Models\Menu;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use URL;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        View::composer('*', function ($view) {
            $menus = Menu::with('children')
                ->whereNull('parent_id')
                ->orderBy('order')
                ->get()
                ->groupBy('section');
            $view->with('menus', $menus);
        });
        URL::forceRootUrl(config('app.url'));
    }
}
