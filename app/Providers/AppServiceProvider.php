<?php

namespace App\Providers;

use App\Models\BarbershopSetting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Pagination\Paginator;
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
        Paginator::useBootstrapFive();

        View::composer('*', function ($view) {
            $settings = Schema::hasTable('barbershop_settings')
                ? BarbershopSetting::current()
                : new BarbershopSetting(['name' => 'Agenda Salão']);

            $view->with('barbershop', $settings);
        });
    }
}
