<?php

namespace App\Providers;

use App\Repositories\PosyanduRepository;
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
        // Kartu peran di sidebar panel Admin: "Akses global · N Posyandu" (angka dari database).
        View::composer('layouts.panel', function ($view) {
            $user = auth()->user();
            $view->with('panelPosyanduTotal', $user?->isAdmin()
                ? app(PosyanduRepository::class)->countByStatus()['total']
                : null);
        });
    }
}
