<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\URL;
use App\Http\View\Composers\GlobalSettingsComposer;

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
        if (app()->environment('production') || isset($_SERVER['VERCEL']) || isset($_ENV['VERCEL'])) {
            URL::forceScheme('https');

            // Pastikan Vite selalu menggunakan manifest hasil build production, bukan dev server localhost:5173
            \Illuminate\Support\Facades\Vite::useHotFile(storage_path('vite.hot'));
        }

        View::composer(['layouts.guest', 'auth.*'], GlobalSettingsComposer::class);
    }
}