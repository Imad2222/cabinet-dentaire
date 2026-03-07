<?php
namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Page d'accueil par défaut = vitrine publique
        \Illuminate\Support\Facades\Route::permanentRedirect('/', '/accueil');
    }
}