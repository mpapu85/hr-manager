<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;


class ObracunGodisnjiOdmor extends Model
{
    use HasFactory;

    // protected $table = 'KAD_OBRACUNI_GODISNJIH_ODMORA';
    // public $timestamps = false;


    private static function pronadjiObracuneZaRadnika($radnik)
    {
        return  DB::table('KAD_OBRACUNI_GODISNJIH_ODMORA')->select(
            'KAD_OBRACUNI_GODISNJIH_ODMORA.GODINA',
            'KAD_OBRACUNI_GODISNJIH_ODMORA.BROJ_OBRACUNA',
            'KAD_OBRACUNI_GODISNJIH_ODMORA.SIFRA_RADNIKA',
            'KAD_OBRACUNI_GODISNJIH_ODMORA.MIN_DANA',
            'KAD_OBRACUNI_GODISNJIH_ODMORA.USLOVI_DANA',
            'KAD_OBRACUNI_GODISNJIH_ODMORA.STAZ_DANA',
            'KAD_OBRACUNI_GODISNJIH_ODMORA.OSTALO_DANA',
            'KAD_OBRACUNI_GODISNJIH_ODMORA.KVAL_DANA',
            'KAD_OBRACUNI_GODISNJIH_ODMORA.DOPRINOS_DANA',
            'KAD_OBRACUNI_GODISNJIH_ODMORA.SOC_STATUS_DANA',
            'KAD_OBRACUNI_GODISNJIH_ODMORA.UKUPNO_DANA',
            'KAD_OBRACUNI_GODISNJIH_ODMORA.RASPOLOZIVO_DANA',
            'KAD_OBRACUNI_GODISNJIH_ODMORA.OPIS',
            'KAD_OBRACUNI_GODISNJIH_ODMORA.BROJ_MESECI_RADA'
        )
            ->selectRaw("coalesce(sum(KAD_RESENJA_ZA_GODISNJE_ODMORE.BROJ_KORISCENIH_DANA),0) as BROJ_KORISCENIH_DANA,
                                    KAD_OBRACUNI_GODISNJIH_ODMORA.RASPOLOZIVO_DANA - coalesce(sum(KAD_RESENJA_ZA_GODISNJE_ODMORE.BROJ_KORISCENIH_DANA),0) as BROJ_PREOSTALIH_DANA, KAD_OBRACUNI_GODISNJIH_ODMORA.ZAKLJUCAN_OBRACUN")
            ->leftJoin('KAD_RESENJA_ZA_GODISNJE_ODMORE', function ($join) {
                $join->on('KAD_OBRACUNI_GODISNJIH_ODMORA.GODINA', '=', 'KAD_RESENJA_ZA_GODISNJE_ODMORE.GODINA')
                    ->on('KAD_OBRACUNI_GODISNJIH_ODMORA.BROJ_OBRACUNA', '=', 'KAD_RESENJA_ZA_GODISNJE_ODMORE.BROJ_OBRACUNA');
            })
            ->where('KAD_OBRACUNI_GODISNJIH_ODMORA.SIFRA_RADNIKA', $radnik)

            ->groupByRaw('KAD_OBRACUNI_GODISNJIH_ODMORA.GODINA, KAD_OBRACUNI_GODISNJIH_ODMORA.BROJ_OBRACUNA, KAD_OBRACUNI_GODISNJIH_ODMORA.SIFRA_RADNIKA, KAD_OBRACUNI_GODISNJIH_ODMORA.MIN_DANA,
                                      KAD_OBRACUNI_GODISNJIH_ODMORA.USLOVI_DANA, KAD_OBRACUNI_GODISNJIH_ODMORA.STAZ_DANA, KAD_OBRACUNI_GODISNJIH_ODMORA.OSTALO_DANA, KAD_OBRACUNI_GODISNJIH_ODMORA.KVAL_DANA,
                                      KAD_OBRACUNI_GODISNJIH_ODMORA.DOPRINOS_DANA, KAD_OBRACUNI_GODISNJIH_ODMORA.SOC_STATUS_DANA, KAD_OBRACUNI_GODISNJIH_ODMORA.UKUPNO_DANA, KAD_OBRACUNI_GODISNJIH_ODMORA.RASPOLOZIVO_DANA,
                                      KAD_OBRACUNI_GODISNJIH_ODMORA.OPIS, KAD_OBRACUNI_GODISNJIH_ODMORA.BROJ_MESECI_RADA, KAD_OBRACUNI_GODISNJIH_ODMORA.ZAKLJUCAN_OBRACUN')
            ->orderByRaw('KAD_OBRACUNI_GODISNJIH_ODMORA.GODINA, KAD_OBRACUNI_GODISNJIH_ODMORA.BROJ_OBRACUNA');
        // ->get();
    }


    // public static function pronadjiObracunZaRadnika($radnik)
    // {
    //     return self::obracun($radnik)->get();
    // }


    private static function pronadjResenjaPoGodiniBrojuObracuna($godina, $brojObracuna)
    {
        return DB::table('KAD_RESENJA_ZA_GODISNJE_ODMORE as R1')
            ->select(
                'R1.GODINA',
                'R1.BROJ_OBRACUNA',
                'R1.DATUM_IZDAVANJA_RESENJA',
                'R1.OD_DATUMA',
                'R1.DO_DATUMA',
                'R1.BROJ_KORISCENIH_DANA',
                'R1.DELOVODNI_BROJ'
            )
            ->selectRaw("R1.DO_DATUMA + case when extract(weekday from R1.DO_DATUMA) = 5 then 3 else 1 end as DATUM_POVRATKA,
                                 O.RASPOLOZIVO_DANA - sum(R2.BROJ_KORISCENIH_DANA) as BROJ_PREOSTALIH_DANA,
                                 cast(count(R2.OD_DATUMA) as integer) as REDNI_BROJ,
                                 coalesce(sum(R2.BROJ_KORISCENIH_DANA)- R1.BROJ_KORISCENIH_DANA, 0) as KORISCENI_DANI")
            ->join('KAD_OBRACUNI_GODISNJIH_ODMORA as O', function ($join) {
                $join->on('R1.GODINA', '=', 'O.GODINA')
                    ->on('R1.BROJ_OBRACUNA', '=', 'O.BROJ_OBRACUNA');
            })
            ->leftJoin('KAD_RESENJA_ZA_GODISNJE_ODMORE as R2', function ($join) {
                $join->on('R1.GODINA', '=', 'R2.GODINA')
                    ->on('R1.BROJ_OBRACUNA', '=', 'R2.BROJ_OBRACUNA')
                    ->on('R1.OD_DATUMA', '>=', 'R2.OD_DATUMA');
            })
            ->where('R1.GODINA', $godina)
            ->where('R1.BROJ_OBRACUNA', $brojObracuna)
            ->groupByRaw('R1.GODINA, R1.BROJ_OBRACUNA, R1.DATUM_IZDAVANJA_RESENJA, R1.OD_DATUMA, R1.DO_DATUMA, R1.BROJ_KORISCENIH_DANA, R1.DELOVODNI_BROJ, O.RASPOLOZIVO_DANA');
        // ->groupByRaw('R1.GODINA, R1.BROJ_OBRACUNA, R1.DATUM_IZDAVANJA_RESENJA, R1.OD_DATUMA, R1.DO_DATUMA, R1.BROJ_KORISCENIH_DANA, R1.DELOVODNI_BROJ');

    }

    // public static function godineObracuna($radnik)
    // {
    //     $obracuni = self::pronadjiObracunZaRadnika($radnik);
    //     return $obracuni->map(function($item){
    //         return $item->GODINA;
    //     });
    // }

    public static function raspolozivoDana($sifra_radnika, $godina_obracuna)
    {
        return self::pronadjiObracuneZaRadnika($sifra_radnika)->get()->where('GODINA', $godina_obracuna)->sum('BROJ_PREOSTALIH_DANA');
        // return self::pronadjiObracuneZaRadnika($data->get('sifra_radnika'))->get()->where('GODINA', $data->get('godina_obracuna'))->sum('BROJ_PREOSTALIH_DANA');
    }

    public static function izracunajOdabraneDane($datumOd, $datumDo)
    {
        $praznici = Praznik::praznici();
        $datumDo->addDay();

        $brojDanaPraznik = $praznici->filter(function ($item) use ($datumOd, $datumDo) {
            return ($item->gte($datumOd) && $item->lte($datumDo) && $item->isWeekday());
        })->count();

        return $datumOd->diffInDaysFiltered(function (Carbon $date) {
            return $date->isWeekday();
        }, $datumDo) - $brojDanaPraznik;
    }

    public static function obracuni($sifraRadnika)
    {
        $podaci = self::pronadjiObracuneZaRadnika($sifraRadnika)->get();;

        $obracuni = collect();

        $podaci->each(function ($item) use ($obracuni) {
            $godina = $obracuni->where('GODINA', $item->GODINA);
            if ($godina->count() == 0)
                $obracuni->push($item);
            else {
                $obracuni->where('GODINA', $item->GODINA)->first()->RASPOLOZIVO_DANA += $item->RASPOLOZIVO_DANA;
                $obracuni->where('GODINA', $item->GODINA)->first()->BROJ_KORISCENIH_DANA += $item->BROJ_KORISCENIH_DANA;
                $obracuni->where('GODINA', $item->GODINA)->first()->BROJ_PREOSTALIH_DANA += $item->BROJ_PREOSTALIH_DANA;
            }
        });

        return $obracuni;
    }

    public static function resenja($sifraRadnika)
    {
        $obracuni = self::pronadjiObracuneZaRadnika($sifraRadnika);
        $resenja = collect();
        $obracuni->each(function ($obracun) use ($resenja) {
            $podaci = ObracunGodisnjiOdmor::pronadjResenjaPoGodiniBrojuObracuna($obracun->GODINA, $obracun->BROJ_OBRACUNA)->get();

            $podaci->each(function ($item) use ($resenja, $obracun) {
                $item->DATUM_IZDAVANJA_RESENJA = $item->DATUM_IZDAVANJA_RESENJA ? Carbon::createFromFormat('Y-m-d', $item->DATUM_IZDAVANJA_RESENJA) : null;
                $item->OD_DATUMA = Carbon::createFromFormat('Y-m-d', $item->OD_DATUMA);
                $item->DO_DATUMA = Carbon::createFromFormat('Y-m-d', $item->DO_DATUMA);
                $item->OPIS = $obracun->OPIS;
                $resenja->push($item);
            });
        });

        return $resenja;
    }

    public static function brojObracuna($sifra_radnika, $godina_obracuna)
    {
        return self::pronadjiObracuneZaRadnika($sifra_radnika)->get()->where('GODINA', $godina_obracuna)->first()->BROJ_OBRACUNA;
    }
}
