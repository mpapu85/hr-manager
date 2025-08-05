<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Casts\FirebirdStringKonvert;

class Zahtev extends Model
{
    use HasFactory;

    protected $table = 'TBL_GODISNJI_ZAHTEV_WEB';
    protected $primaryKey = 'ID';
    protected $casts = [
        'RAZLOG' => FirebirdStringKonvert::class,
        'OD_DATUMA' => 'datetime',
        'DO_DATUMA' => 'datetime'
    ];
    protected $dateFormat = 'd.m.Y';

    public $timestamps = false;
    public $incrementing = false;

    protected $fillable = [
        'ID',
        'SIFRA_RADNIKA',
        'BROJ_OBRACUNA',
        'GODINA_OBRACUNA',
        'IDODELJENJA',
        'OD_DATUMA',
        'DO_DATUMA',
        'BROJ_DANA',
        'RAZLOG',
        'STATUS',
        'CREATED_AT',
        'UPDATED_AT'
    ];

    public function radnik()
    {
        return $this->belongsTo(Radnik::class, 'SIFRA_RADNIKA', 'SIFRA_RADNIKA');
    }

    public function naCekanju()
    {
        return $this->STATUS == 0;
    }

    public function odobren()
    {
        return $this->STATUS == 1;
    }

    public function odbijen()
    {
        return $this->STATUS == 2;
    }
}
