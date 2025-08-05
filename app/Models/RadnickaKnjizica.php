<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Casts\FirebirdStringKonvert;

class RadnickaKnjizica extends Model
{
    use HasFactory;

    protected $table = 'RADNAKNJIZICA';
    protected $primaryKey = 'IDRADNIKA';
    protected $casts = [
        'PREDUZECE' => FirebirdStringKonvert::class,
        'DATUM1' => 'datetime',
        'DATUM2' => 'datetime'
    ];

    // protected $dates = ['DATUM1','DATUM2'];

    public function radnik()
    {
        return $this->belongsTo(Radnik::class, 'IDRADNIKA', 'SIFRA_RADNIKA');
    }

    // public static function aktivni($request) // staviti attrbute za pretagu / pozvato search da pretrazi radnike mozdau radnike
    // {

    //     return self::pretrazi(self::whereRaw('current_date between coalesce(datum1, current_date) and coalesce(datum2, current_date)')->whereHas('radnik')->with('radnik'), $request);
    // }

    // private static function pretrazi($radnici, $filteri)
    // {
    //     return self::whereRaw('current_date between coalesce(datum1, current_date) and coalesce(datum2, current_date)')->whereHas('radnik')->with(['radnik' => function($q)use($filteri){
    //         if(!is_null($filteri->get('poslovnica')))
    //             $q = $q->where('IDSEDISTE', $filteri->get('poslovnica'));
    //         if(!is_null($filteri->get('odeljenje')))
    //             $q =  $q->where('IDODELJENJE', $filteri->get('odeljenje'));
    //         return $q;
    //     }]);
    // }

}
