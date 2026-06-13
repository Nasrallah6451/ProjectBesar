<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View; // <--- Tambahkan ini
use Illuminate\Support\Facades\Request; // <--- Tambahkan ini

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Bagikan variabel ke seluruh view
        View::composer('*', function ($view) {
            $isGuestPage = in_array(Request::path(), ['/', 'tentang', 'fitur', 'faq']);
            $view->with('isGuestPage', $isGuestPage);
        });
    }
}