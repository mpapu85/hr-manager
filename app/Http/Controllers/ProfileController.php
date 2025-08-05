<?php

namespace App\Http\Controllers;

use App\Models\ObracunGodisnjiOdmor;
use App\Models\Zahtev;
use Illuminate\Http\Request;
use Carbon\Carbon;

use App\Models\Radnik;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;


class ProfileController extends Controller
{
    public function show($sifra_radnika, Request $request)
    {
        $this->mozesVidetiStranicu($sifra_radnika);

        $radnik = Radnik::findOrFail($sifra_radnika);
        $obracuni = ObracunGodisnjiOdmor::obracuni($sifra_radnika)->sortByDesc('GODINA');
        $godineObracuna = $obracuni->pluck('GODINA');
        $radnickaKnjizica = $radnik->radnickaKnjizica;
        $trenutnoZaposlenje = $radnik->trenutnoZaposlenje(); //->pluck('DATUM1')->unique();
        $aktivan = $radnik->aktivan();
        // dd($radnik->isOdgovornoLice());

        return view('laravel.user-profile', compact('radnik', 'godineObracuna', 'obracuni', 'radnickaKnjizica', 'trenutnoZaposlenje', 'aktivan'));
    }

    public function update(Request $request)
    {

    }

    public function uploadImage(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpg'
        ]);

        $slika = $request->file('avatar');
        $nazivSlike = $request->get('sifra_radnika').'.'.$slika->extension();

        $slika->storeAs(
            'avatars', $nazivSlike
        );

        return  redirect()->back()->with('succes', 'Uspešno ste dodali sliku');
    }

    public function dokumenti($sifra_radnika)
    {
        $this->mozesVidetiStranicu($sifra_radnika);

        $platniListici = $this->liste($sifra_radnika, 'liste');
        $porezListici = $this->liste($sifra_radnika, 'PPPO');
        $resenja = $this->liste($sifra_radnika, 'resenja');

        // dd($resenja);
        return view('laravel.user-profile-dokumenti', compact('platniListici', 'porezListici', 'sifra_radnika', 'resenja'));
    }

    public function zahtevi($sifra_radnika)
    {
        $zahtevi = Zahtev::where('SIFRA_RADNIKA', $sifra_radnika)->orderByRaw('CREATED_AT DESC')->get();

        return view('laravel.user-profile-zahtevi', compact('zahtevi', 'sifra_radnika'));
    }

    public function istorija($sifra_radnika)
    {
        $godineObracuna = ObracunGodisnjiOdmor::obracuni($sifra_radnika)->pluck('GODINA');
        $resenja = ObracunGodisnjiOdmor::resenja($sifra_radnika)->sortByDesc('DATUM_IZDAVANJA_RESENJA');

        return view('laravel.user-profile-istorija', compact('resenja', 'godineObracuna', 'sifra_radnika'));
    }

    public function raspolozivoDana(Request $request)
    {
        return ObracunGodisnjiOdmor::raspolozivoDana($request->get('sifra_radnika'), $request->get('godina_obracuna'));
    }

    public function odabranoDana(Request $request)
    {
        if ($request->get('date_range') == '') return 0;

        return ObracunGodisnjiOdmor::izracunajOdabraneDane(Carbon::parse(Str::before($request->get('date_range'), ' ')), Carbon::parse(Str::afterLast($request->get('date_range'), ' ')));
    }

    public function preuzmiFajl(Request $request, $file)
    {
        return Storage::disk($this->proveriStorageDisk($request->get('tip')))->download($request->get('sifra_radnika').'/'.$file);
    }

    public function pogledajFajl(Request $request, $file)
    {
        $pdfFajl = Storage::disk($this->proveriStorageDisk($request->get('tip')))->get($request->get('sifra_radnika').'/'.$file);
        return response($pdfFajl, 200)->header('Content-Type', 'application/pdf');
    }

    public function resetLozinka($sifraRadnika)
    {
        $radnik = Radnik::findOrFail($sifraRadnika);

        if(!is_null($radnik->JMBG) || !empty($radnik->JMBG || !$radnik->superAdmin()))
        {
            $radnik->update(['HR_PASSWORD' => Hash::make($radnik->JMBG)]);
            return back()->with('succes', 'Uspešno resetovana lozinka.');
        }

        return back();
    }

    private function liste($sifra_radnika, $disk)
    {
        $disk = $this->proveriStorageDisk(($disk));
        $files =  Storage::disk($disk)->allFiles($sifra_radnika);

        return array_map(function ($file) {
            return basename($file);
        }, $files);
    }

    private function mozesVidetiStranicu($sifra_radnika)
    {
        $profil = Radnik::findOrFail($sifra_radnika);
        $this->authorize('view', [Radnik::class, $profil]);
    }

    private function proveriStorageDisk($disk)
    {
        $diskovi = array_keys(config('filesystems.disks'));

        if(in_array($disk, $diskovi))
            return $disk;
    }
}
