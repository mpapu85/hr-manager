<?php

namespace App\Http\Controllers;

use App\Http\Requests\MenadzerOdeljenjaUpdateRequest;
use Illuminate\Http\Request;
use App\Models\Odeljenje;
use App\Models\Radnik;

class MenadzerOdeljenjaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $this->authorize('manage-users', Radnik::class);
        return view('laravel.menadzeri.index', ['odeljenja' => Odeljenje::aktvinaOdeljenja()->get()]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $this->authorize('manage-users', Radnik::class);
        $odeljenje = Odeljenje::find($id);
        return view('laravel.menadzeri.edit', ['radnici' => Radnik::zaposleni(request())->get(), 'odeljenje' => $odeljenje]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Odeljenje  $odeljenje
     * @return \Illuminate\Http\Response
     */
    public function update(MenadzerOdeljenjaUpdateRequest $request, $id)
    {
        $odeljenje = Odeljenje::findOrFail($id);
        $podaci = $request->validated();

        $dodeljen = $odeljenje->update([
            'SIFRA_ODG_LICA' => $podaci['radnik']
        ]);

        if($dodeljen){
            Radnik::find($podaci['radnik'])->update([
                'WEB_ROLE_ID' => 3
            ]);
        }


        return redirect()->route('menadzer-odeljenja')->with('succes', 'Podatak uspešno sačuvan.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Odeljenje  $odeljenje
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $this->authorize('manage-users', Radnik::class);
        $odeljenje = Odeljenje::findOrFail($id);

        Radnik::find($odeljenje->SIFRA_ODG_LICA)->update([
            'WEB_ROLE_ID' => null
        ]);

        $odeljenje->update([
            'SIFRA_ODG_LICA' => null
        ]);

        return redirect()->route('menadzer-odeljenja')->with('succes', 'Menadžer odeljenja je uspešno obrisan.');
    }


}
