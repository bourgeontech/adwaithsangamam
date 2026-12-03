<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Temple;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // $temple = Temple::first();
        // view()->share('templeInfo', $temple);
    }
}
