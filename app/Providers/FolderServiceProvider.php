<?php

namespace App\Providers;

use App\Models\Radnik;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
// use Ejetar\LaravelFirebird\FirebirdServiceProvider;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Storage;


class FolderServiceProvider extends ServiceProvider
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
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        $radnici = Radnik::zaposleni(request())->select('SIFRA_RADNIKA')->get();

        $radnici->each(function($radnik) {
            $this->kreirajDirektorijumeZaRadnika($radnik->SIFRA_RADNIKA);
        });
        // Radnik::zaposleni(request())
        //     ->select('SIFRA_RADNIKA')
        //     ->get()
        //     ->map(function($radnik){
        //         if (!Storage::disk('liste')->exists($radnik->SIFRA_RADNIKA))
        //             Storage::disk('liste')->makeDirectory($radnik->SIFRA_RADNIKA, 0775, true);

        //         if (!Storage::disk('PPPO')->exists($radnik->SIFRA_RADNIKA))
        //             Storage::disk('PPPO')->makeDirectory($radnik->SIFRA_RADNIKA, 0775, true);

        //         if(!Storage::disk('resenja')->exists($radnik->SIFRA_RADNIKA))
        //             Storage::disk('resenja')->makeDirectory($radnik->SIFRA_RADNIKA, 0775, true);
        //     }
        // );
    }

    /**
     * Kreira potrebne direktoijume za radnika koji nema kreirane direktorijume.
     *
     * @param string $sifraRadnika
     * @return void
     */
    protected function kreirajDirektorijumeZaRadnika($sifraRadnika)
    {
        $disks = ['liste', 'PPPO', 'resenja'];

        foreach ($disks as $disk) {
            if (!Storage::disk($disk)->exists($sifraRadnika)) {
                try {
                    Storage::disk($disk)->makeDirectory($sifraRadnika, 0775, true);
                    Log::info("Kreiran direktorijum za radnika sa šifrom {$sifraRadnika} za storage disk {$disk}.");
                } catch (\Exception $e) {
                    Log::info("Neuspešno kreiranje direktorijum za radnika sa šifrom {$sifraRadnika} za storage disk {$disk}: " . $e->getMessage());
                }
            }
        }
    }
}
