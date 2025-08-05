<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use App\Casts\FirebirdStringKonvert;

class Opstina extends Model
{
    use HasFactory;

    protected $table = 'KADROVSKO_OPSTINE';
    protected $primaryKey = 'SIFRA_OPSTINE';
    protected $keyType = 'string';
    protected $casts = [
        'IME_OPSTINE' => FirebirdStringKonvert::class,
    ];

    public $timestamps = false;



    public function mesta()
    {
        return $this->hasMany(Mesto::class, 'SIFRA_OPSTINE', 'SIFRA_OPSTINE');
    }



}
