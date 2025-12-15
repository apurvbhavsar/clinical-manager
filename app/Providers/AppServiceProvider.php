<?php

namespace App\Providers;

use App\Models\Product;
use App\Models\Appointment;
use App\Observers\ProductObserver;
use App\Observers\AppointmentObserver;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;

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
        // Fix for "Specified key was too long" error in older MySQL versions
        Schema::defaultStringLength(191);
        
        Product::observe(ProductObserver::class);
        Appointment::observe(AppointmentObserver::class);
    }
}
