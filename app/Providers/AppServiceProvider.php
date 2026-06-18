<?php

namespace App\Providers;

use App\Models\Konten;
use App\Support\Cart;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Konten toko tersedia di semua halaman shop (navbar + footer)
        View::composer('shop.*', function ($view) {
            $view->with('konten', Konten::first());
            $view->with('cartCount', Cart::count());
        });
    }
}
