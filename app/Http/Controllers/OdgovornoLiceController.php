<?php

namespace App\Http\Controllers;

use App\Http\Requests\OdgovornoLiceStoreRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Radnik;
use App\Models\OdgovornoLice;
use Illuminate\Support\Facades\DB;

class OdgovornoLiceController extends Controller
{
    public function create($sifra_radnika)
    {
        $this->authorize('manage-users', Radnik::class);

        $sviRadnici = Radnik::zaposleni(request())->get();
        $radnik = Radnik::findOrFail($sifra_radnika);

        return view('laravel.odgovornaLica.create', ['radnik' => $radnik, 'sifra_radnika' => $sifra_radnika, 'svi_radnici' => $sviRadnici]);
    }

    public function store(OdgovornoLiceStoreRequest $request, OdgovornoLice $odgovornoLice)
    {
        $this->authorize('manage-users', Radnik::class);

        $podaci = $request->validated();

        $odgovornoLice->create([
            'SIFRA_RADNIKA' => $podaci['sifra_radnika'],
            'SIFRA_ODGOVORNOG_LICA' => $podaci['sifra_odgovornog_lica']
        ]);

        return redirect()->route('radnik-management')->with('succes', 'Uspešno dodato odgovorno lice za radnika '.$request->get('radnik').'.');
    }

    public function edit($sifra_radnika)
    {
        $this->authorize('manage-users', Radnik::class);

        $sviRadnici = Radnik::zaposleni(request())->get();
        $radnik = Radnik::findOrFail($sifra_radnika);

        return view('laravel.odgovornaLica.edit', ['radnik' => $radnik, 'sifra_radnika' => $sifra_radnika, 'svi_radnici' => $sviRadnici]);
    }

    public function destroy($id)
    {
        $this->authorize('manage-users', Radnik::class);

        $this->authorize('delete', Zahtev::class);
        OdgovornoLice::findOrFail($id)->delete();

        return redirect()->route('radnik-management');
    }

    public function update(OdgovornoLiceStoreRequest $request, $sifra_radnika)
    {
        $this->authorize('manage-users', Radnik::class);

        $odgovornoLice = OdgovornoLice::where('SIFRA_RADNIKA', $sifra_radnika);
        $podaci = $request->validated();

        $odgovornoLice->update([
            'SIFRA_RADNIKA' => $podaci['sifra_radnika'],
            'SIFRA_ODGOVORNOG_LICA' => $podaci['sifra_odgovornog_lica']
        ]);

        return redirect()->back()->with('succes', 'Podatak uspešno sačuvan.');
    }
}
