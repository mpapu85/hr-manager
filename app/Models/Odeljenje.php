<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Casts\FirebirdStringKonvert;


class Odeljenje extends Model
{
    use HasFactory;

    protected $table = 'ODELJENJA';
    protected $primaryKey = 'IDODELJENJA';
    public $timestamps = false;
    protected $casts = [
        'NAZIV' => FirebirdStringKonvert::class,
    ];

    protected $fillable = [
        'SIFRA_ODG_LICA'
    ];




    public function menadzer()
    {
        return $this->hasOne(Radnik::class, 'SIFRA_RADNIKA', 'SIFRA_ODG_LICA')->withDefault();
    }

    public static function aktvinaOdeljenja()
    {
        return self::where('JE_AKTIVNO',1)->where('KADROVSKO',1)->select('IDODELJENJA', 'NAZIV', 'SIFRA_ODG_LICA', 'SIFRA_ZAM_ODG_LICA');
    }

    public static function odeljenjeMenadzer($sifra_radnika)
    {
        return self::where('SIFRA_ODG_LICA', $sifra_radnika)->get()->map(function($odeljenje) {
            return $odeljenje->IDODELJENJA;
        });
        // dd($test);
        // return self::where('SIFRA_ODG_LICA', $sifra_radnika)->first()?->IDODELJENJA;
    }


}
