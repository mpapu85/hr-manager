<?php

namespace App\Providers;

use App\Hash\Sha256Hasher;
use App\Models\Radnik;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Hash::extend('sha256', static function (){
            return new Sha256Hasher();
        });

        //logo firme
        view()->composer('auth.logout', function ($view) {
            $view->with('radnik',
                Radnik::where('SIFRA_RADNIKA', auth()->user()->SIFRA_RADNIKA)->first()->RADNIK
            );
        });

        view()->composer('layouts.navbars.auth.sidenav', function ($view) {
            $view->with('logo', '/assets/img/logo.png');
        });
    }
}
