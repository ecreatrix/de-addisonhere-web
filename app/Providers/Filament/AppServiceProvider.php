<?php

namespace App\Providers\Filament;

use Filament\Support\Facades\FilamentView;
use Illuminate\Foundation\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        FilamentView::registerRenderHook(
            'panels::head.start',
            fn(): string => ( new Vite() )( ['resources/styles/filament.css'] ),
        );
    }

    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }
}
