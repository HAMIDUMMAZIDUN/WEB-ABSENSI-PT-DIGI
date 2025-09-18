<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Path ke halaman "home" untuk aplikasi Anda.
     *
     * Ini digunakan untuk pengalihan setelah otentikasi.
     *
     * @var string
     */
    public const HOME = '/dashboard';

    /**
     * Mendefinisikan binding model-rute, pola filter, dll.
     *
     * @return void
     */
    
public function boot(): void
{
    $this->routes(function () {
        // Perintah ini akan memuat file routes/api.php
        // dan secara otomatis memberikan awalan (prefix) '/api'
        Route::middleware('api')
            ->prefix('api')
            ->group(base_path('routes/api.php'));

        // Perintah ini memuat file routes/web.php
        Route::middleware('web')
            ->group(base_path('routes/web.php'));
    });
}

    /**
     * Mengkonfigurasi rate limiter untuk aplikasi.
     *
     * @return void
     */
    protected function configureRateLimiting()
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });
    }
}