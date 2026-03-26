<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
use App\Models\SiteSetting;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Memastikan tabel sudah ada sebelum memanggil data (mencegah error saat awal install)
        if (Schema::hasTable('site_settings')) {
            $settings = SiteSetting::first();
            View::share('settings', $settings);
        }
    }
}