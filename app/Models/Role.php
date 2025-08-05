<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    protected $table = 'TBL_WEB_GODISNJI_ROLES';
    protected $primaryKey = 'ID';
    protected $casts = [
        'CREATED_AT' => 'datetime',
        'UPDATED_AT' => 'datetime'
    ];
    // protected $dates = [
    //     'CREATED_AT',
    //     'UPDATED_AT',
    // ];

    public $incrementing = false;

    protected $guarded = [];

    public function radnici() {
        return $this->hasMany(Radnik::class, 'ID', 'WEB_ROLE_ID');
    }
}
