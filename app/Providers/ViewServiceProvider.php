<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use App\Http\View\Composers\SettingsComposer;

class ViewServiceProvider extends ServiceProvider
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
        // Memberitahu Laravel untuk menjalankan SettingsComposer setiap kali
        // file 'layouts.app' akan ditampilkan.
        View::composer('layouts.app', SettingsComposer::class);
    }
}
