<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;


class Praznik extends Model
{
    use HasFactory;

    protected $table = 'ZARADA_PRAZNIK';
    public $timestamps = false;
    public $incrementing = false;

    public static function praznici()
    {
        return self::where('GODINA', now()->year)->where('VRSTA_PRAZNIKA', 'D')->get()->map(function ($item) {
            return Carbon::createFromFormat('Y-m-d', $item->GODINA.'-'.$item->MESEC.'-'.$item->DAN);
        });
    }





}
