<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Casts\FirebirdStringKonvert;

class Mesto extends Model
{
    use HasFactory;

    protected $table = 'KADROVSKO_NASELJA';
    protected $primaryKey = 'SIFRA_NASELJA';
    protected $keyType = 'string';

    public $timestamps = false;

    protected $casts = [
        'NAZIV_NASELJA' => FirebirdStringKonvert::class,
    ];

    public function opstina()
    {
        return $this->belongsTo(Opstina::class, 'SIFRA_OPSTINE', 'SIFRA_OPSTINE');
    }




}
