<?php

namespace App\Providers;

use App\Models\Radnik;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\ServiceProvider;

class HrPassowrdServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Dodeljuje jmbg kao sifru ako radnik nema definisanu sifru
     *
     * @return void
     */
    public function boot()
    {
        Radnik::zaposleni(request())
              ->whereNull('HR_PASSWORD')
              ->select('SIFRA_RADNIKA', 'JMBG')
              ->get()
              ->map(function($radnik){
                  $radnik->update([
                      'HR_PASSWORD' => Hash::make($radnik->JMBG)
                  ]);
              });
    }
}
