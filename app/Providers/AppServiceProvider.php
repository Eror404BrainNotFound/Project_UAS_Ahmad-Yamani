<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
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
        // Data contoh tautan sistem informasi untuk footer (belum ada database).
        View::composer('components.footer', function ($view) {
            $view->with('siteLinks', [
                ['label' => 'SIAKAD Nusantara', 'url' => '#'],
                ['label' => 'Sistem Tracer Study Alumni', 'url' => '#'],
                ['label' => 'Perpustakaan Digital & Repositori', 'url' => '#'],
                ['label' => 'Portal Kemitraan Industri', 'url' => '#'],
            ]);
        });
    }
}
