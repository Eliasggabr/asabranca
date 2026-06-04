<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema; // 1. ADICIONE ESSA LINHA AQUI EM CIMA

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
        // 2. ADICIONE ESSA LINHA AQUI DENTRO DO BOOT
        Schema::defaultStringLength(191);
    }
}