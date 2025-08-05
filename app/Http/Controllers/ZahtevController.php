<?php

namespace App\Http\Controllers;

use App\Http\Requests\ZahtevStoreRequest;
use App\Http\Requests\ZahtevUpdateRequest;
use App\Mail\PodnetZahtev;
use App\Mail\PromenaStatusaZahtev;
use App\Models\ObracunGodisnjiOdmor;
use App\Models\Odeljenje;
use App\Models\OdgovornoLice;
use App\Models\Radnik;
use App\Models\Zahtev;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;



class ZahtevController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $this->authorize('zahtev-viewAny', Radnik::class);
        $zahtevi = $this->pripremiZahteve($request);

        return view('laravel.zahtevi.index', ['zahtevi' => $zahtevi]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($sifra_radnika)
    {
        $radnik = Radnik::findOrFail($sifra_radnika);
        $this->authorize('view', [$radnik, Zahtev::class]);

        $godine = ObracunGodisnjiOdmor::obracuni($sifra_radnika)->sortByDesc('GODINA')->pluck('GODINA');

        return view('laravel.zahtevi.create', ['godineObracuna' => $godine, 'sifra_radnika' => $sifra_radnika]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ZahtevStoreRequest $request, Zahtev $zahtev)
    {
        $podaci = $request->validated();

        $snimljeno = $zahtev->create([
            'ID'              => $this->id(),
            'SIFRA_RADNIKA'   => $podaci['sifra_radnika'],
            'BROJ_OBRACUNA'   => ObracunGodisnjiOdmor::brojObracuna($podaci['sifra_radnika'], $podaci['godina_obracuna']),
            'IDODELJENJA'     => $this->odeljenjeRadnika($podaci['sifra_radnika']),
            'GODINA_OBRACUNA' => $podaci['godina_obracuna'],
            'OD_DATUMA'       => Carbon::parse( Str::before($podaci['odDoDatum'], ' '))->format('d.m.Y'),
            'DO_DATUMA'       => Carbon::parse(Str::afterLast($podaci['odDoDatum'], ' '))->format('d.m.Y'),
            'BROJ_DANA'       => $podaci['odabrani_dani'],
            'RAZLOG'          => $podaci['razlog'],
            'STATUS'          => $this->defaultStatus(),
            'CREATED_AT'      => Carbon::parse(now()->format('d.m.Y H:i:s'))->toDateTimeString()
        ]);

        if($snimljeno){
            $url = route('radnik-zahtev-edit', $snimljeno->ID);
            $radnik = Radnik::findorFail($request->get('sifra_radnika'));
            $this->posaljiEmail($podaci, $radnik, $url);
        }

        return redirect()->route('profil-info', $podaci['sifra_radnika'])->with('succes', 'Zahtev za godišnji je uspešno poslat.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Zahtev  $zahtev
     * @return \Illuminate\Http\Response
     */
    public function show(Zahtev $zahtev)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Zahtev  $zahtev
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $zahtev = Zahtev::findOrFail($id);

        $this->authorize('update',[Zahtev::class, $zahtev]);
        $zahtev->odDoDatum = $zahtev->OD_DATUMA->format('d.m.Y').' do '. $zahtev->DO_DATUMA->format('d.m.Y');

        return view('laravel.zahtevi.edit', ['zahtev' => $zahtev,
                                             'raspolozivoDana' => ObracunGodisnjiOdmor::raspolozivoDana($zahtev->SIFRA_RADNIKA, $zahtev->GODINA_OBRACUNA),
                                             'odabranoDana' => ObracunGodisnjiOdmor::izracunajOdabraneDane($zahtev->OD_DATUMA, $zahtev->DO_DATUMA)]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Zahtev  $zahtev
     * @return \Illuminate\Http\Response
     */
    public function update(ZahtevUpdateRequest $request, $id)
    {
        $zahtev = Zahtev::findOrFail($id);
        $provereno = $request->validated();

        $izmenjenZahtev = $zahtev->update([
            'OD_DATUMA'  => Carbon::parse( Str::before($request->get('odDoDatum'), ' '))->format('d.m.Y'),
            'DO_DATUMA'  => Carbon::parse(Str::afterLast($request->get('odDoDatum'), ' '))->format('d.m.Y'),
            'BROJ_DANA'  => $provereno['odabrani_dani'],
            'RAZLOG'     => $provereno['razlog'],
            'STATUS'     => $provereno['status'],
            'UPDATED_AT' => Carbon::parse(now()->format('d.m.Y H:i:s'))->toDateTimeString()
        ]);

        if($izmenjenZahtev && ($provereno['status'] != 0))
        {
            $adminMailovi = Radnik::adminMail();

            try {
                foreach ($adminMailovi as $email) {
                    sleep(1);
                    Mail::to($email)->send(new PromenaStatusaZahtev($provereno, $zahtev));
                }
                if(!$adminMailovi->contains($zahtev->radnik->LICNI_MAIL))
                    Mail::to($zahtev->radnik->LICNI_MAIL)->send(new PromenaStatusaZahtev($provereno, $zahtev));
            } catch (\Exception $e) {
                Log::error($e->getMessage());
            }
        }

        return redirect()->route('radnik-zahtev')->with('succes', 'Zahtev je uspešno izmenjen.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Zahtev  $zahtev
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $this->authorize('delete', Zahtev::class);
        $zahtev = Zahtev::findOrFail($id)->delete();

        return redirect()->route('radnik-zahtev')->with('succes', 'Zahtev je uspešno obrisan.');

    }

    private function id()
    {
        $gen = DB::table('SP_GEN_TBL_GODISNJI_ZAHTEV_WEB_')->first();
        return $gen->ID;
    }

    private function defaultStatus()
    {
        return 0;
    }

    private function odeljenjeRadnika($sifra_radnika)
    {
        return Radnik::where('SIFRA_RADNIKA', $sifra_radnika)->first()->IDODELJENJE;
    }

    private function posaljiEmail($podaci, $radnik, $url)
    {
        $adminMailovi = Radnik::adminMail();
        $menadzerMail = $radnik->menadzerMail();

        // salji mail adminu ili adminima
        foreach ($adminMailovi as $email) {
            sleep(1);
            try {
                Mail::to($email)->send(new PodnetZahtev($podaci, $radnik, $url));
            } catch (\Exception $e) {
                Log::error($e->getMessage());
            }
        }

        // salji manedzeru odeljenja
        if((!empty($menadzerMail))){
            try {
                Mail::to($menadzerMail)->send(new PodnetZahtev($podaci, $radnik, $url));
            } catch (\Exception $e) {
                Log::error($e->getMessage());
            }
        }
    }

    private function zahteviStatusFilter($request)
    {
        $zahtevi = Zahtev::orderByRaw('STATUS ASC, CREATED_AT DESC')->get();

        if(!$request->has('status'))
            $zahtevi = $zahtevi->where('STATUS', 0);

        if($request->get('status') === '0')
            $zahtevi = $zahtevi->where('STATUS', 0);

        if($request->input('status') === '1')
            $zahtevi = $zahtevi->where('STATUS', 1);

        if($request->input('status') === '2')
            $zahtevi = $zahtevi->where('STATUS', 2);

        return $zahtevi;
    }

    // to do - refaktorisati
    private function pripremiZahteve($request)
    {
        $zahtevi = $this->zahteviStatusFilter($request);

        if(auth()->user()->imaOdgovornoLice())
            $zahtevi = $zahtevi->whereNotIn('SIFRA_RADNIKA', auth()->user()->SIFRA_RADNIKA); //nemoj prikazivati zahtev za radnika ako ima odgovorno lice

        if(!auth()->user()->isMenadzer() && auth()->user()->isOdgovornoLice())
        {
            return $zahtevi->whereIn('SIFRA_RADNIKA', OdgovornoLice::radniciZaOdgovornoLice(auth()->user()->SIFRA_RADNIKA));
        }
        elseif(auth()->user()->isMenadzer() && !auth()->user()->isOdgovornoLice())
        {
            return $zahtevi->whereIn('IDODELJENJA', Odeljenje::odeljenjeMenadzer(auth()->user()->SIFRA_RADNIKA));
        }
        elseif(auth()->user()->isMenadzer() && auth()->user()->isOdgovornoLice())
        {
            return $zahtevi->filter(function($zahtev){
                return in_array($zahtev->IDODELJENJA, Odeljenje::odeljenjeMenadzer(auth()->user()->SIFRA_RADNIKA)->toArray())
                    || in_array($zahtev->SIFRA_RADNIKA, OdgovornoLice::radniciZaOdgovornoLice(auth()->user()->SIFRA_RADNIKA)->toArray());
            });
        }
        else
            return $zahtevi;
    }
}
