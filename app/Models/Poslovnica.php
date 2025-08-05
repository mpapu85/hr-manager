<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Casts\FirebirdStringKonvert;

class Poslovnica extends Model
{
    use HasFactory;

    protected $table = 'TBLSEDISTE';
    protected $primaryKey = 'ID';
    protected $casts = [
        'SEDISTE' => FirebirdStringKonvert::class,
        'ADRESA' => FirebirdStringKonvert::class
    ];
    public $timestamps = false;
    public $incrementing = false;


}
