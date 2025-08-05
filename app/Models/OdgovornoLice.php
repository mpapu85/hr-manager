<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class OdgovornoLice extends Model
{
    use HasFactory;

    protected $table = 'HR_ODGOVORNA_LICA';
    protected $primaryKey = 'ID';

    public $timestamps = false;
    public $incrementing = false;

    protected $fillable = [
        'SIFRA_RADNIKA',
        'SIFRA_ODGOVORNOG_LICA'
    ];

    private function generisiId()
    {
        $gen = DB::table('SP_GEN_HR_ODGOVORNA_LICA_ID')->first();
        return $gen->ID;
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function($model){
            if(!$model->getKey())
            {
                $model->{$model->getKeyName()} = $model->generisiId();
            }
        });
    }

    public function nadredjeni()
    {
        return $this->hasOne(Radnik::class, 'SIFRA_RADNIKA', 'SIFRA_ODGOVORNOG_LICA');
    }


    public static function radniciZaOdgovornoLice($sifraRadnika)
    {
        return self::where('SIFRA_ODGOVORNOG_LICA', $sifraRadnika)->get()->map(function($radnik) {
            return $radnik->SIFRA_RADNIKA;
        });
    }


}
