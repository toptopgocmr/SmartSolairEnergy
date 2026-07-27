<?php

namespace App\Providers;

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Evite l'erreur MySQL/MariaDB "clé trop longue" sur les colonnes
        // uniques en utf8mb4 (index limité à 767 octets sur les anciennes versions).
        Schema::defaultStringLength(191);
    }
}
