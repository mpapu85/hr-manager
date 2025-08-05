<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Casts\FirebirdStringKonvert;

class Drzava extends Model
{
    use HasFactory;

    protected $table = 'KADROVSKO_ZEMLJE';
    protected $primaryKey = 'SIFRA_ZEMLJE';
    public $timestamps = false;
    protected $casts = [
        'NAZIV_ZEMLJE' => FirebirdStringKonvert::class
    ];

}
