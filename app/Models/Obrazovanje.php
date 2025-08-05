<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Obrazovanje extends Model
{
    use HasFactory;

    protected $table = 'KADROVSKO_NIVOI_KVALIFIKACIJA';
    protected $primaryKey = 'SIFRA_NIVOA_KVALIFIKACIJE';
    public $timestamps = false;

}
