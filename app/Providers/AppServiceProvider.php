<?php

namespace App\Providers;

use Filament\Facades\Filament;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // So that Artisan commands (e.g. make:filament-user) have a current panel
        if (app()->runningInConsole()) {
            try {
                Filament::setCurrentPanel(Filament::getDefaultPanel());
            } catch (\Throwable $e) {
                // No default panel registered yet
            }
        }
    }
}
