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
        if (str_starts_with((string) config('app.url'), 'https://')) {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }
        
        \Illuminate\Support\Facades\Auth::provider('supabase-profiles', fn ($app, array $config) => new \App\Auth\SupabaseUserProvider());
        // Badge jumlah barang di ikon keranjang navbar.
        \Illuminate\Support\Facades\View::composer('partials.navbar', function ($view) {
            $view->with('navCartCount', auth()->check() ? \App\Support\Cart::count(\App\Support\Waitlist::profileId()) : 0);
        });
    }
}
