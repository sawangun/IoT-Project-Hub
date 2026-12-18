<?php

namespace App\Providers;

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
        \Illuminate\Support\Facades\Auth::provider('supabase-profiles', fn ($app, array $config) => new \App\Auth\SupabaseUserProvider());
        // Badge jumlah proyek tersimpan di ikon hati navbar.
        \Illuminate\Support\Facades\View::composer('partials.navbar', function ($view) {
            $view->with('navSavedCount', auth()->check() ? \App\Support\HubStats::savedCountFor(auth()->id()) : 0);
        });
    }
}
