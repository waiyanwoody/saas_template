<?php

namespace App\Providers;

use Filament\Facades\Filament;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class FilamentServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Restrict Filament access to admin users
        Filament::serving(function () {
            Gate::define('viewFilament', function ($user) {
                return $user->role === 'admin';
            });
        });
    }
}
