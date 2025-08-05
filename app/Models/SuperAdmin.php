<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\HasApiTokens;

class SuperAdmin extends Authenticatable
{
    use HasApiTokens;

    protected $table = 'TBLRADNICI';
    protected $primaryKey = 'SIFRA_RADNIKA';
    protected $hidden = [
        'PASSWD',
        // 'JMBG'
    ];

    // // protected $guard = 'superAdmin';

    // public function isSuperAdmin()
    // {
    //     return $this->WEB_ROLE_ID === 1;
    // }

    // /**
    // * Always encrypt the password when it is updated.
    // *
    // * @param $value
    // * @return string
    // */
    // public function setPasswordAttribute($value)
    // {
    //     $this->attributes['PASSWD'] = Hash::make($value);
    // }

    // /**
    // * Get the password for the user.
    // *
    // * @return string
    // */
    // public function getAuthPassword()
    // {
    //     return $this->PASSWD;
    // }

    // /**
    //  * Get the login username to be used by the controller.
    //  *
    //  * @return string
    //  */
    // public function username()
    // {
    //     return 'KORISNICKO_IME';
    // }
}
