<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\ClinicSetting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;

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
        View::share('clinic', null);

        if (
            ! app()->runningInConsole()
            && Schema::hasTable('clinic_settings')
        ) {
            View::share(
                'clinic',
                ClinicSetting::query()->first()
            );
        }
    }
}
