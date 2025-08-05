<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;

use App\Casts\FirebirdStringKonvert;

class Radnik extends Authenticatable
{
    use HasApiTokens;

    protected $table = 'TBLRADNICI';
    protected $primaryKey = 'SIFRA_RADNIKA';
    protected $hidden = [
        'PASSWD'//,
        // 'JMBG'
    ];

    protected $casts = [
        'RADNIK'         => FirebirdStringKonvert::class,
        'PREZIME'        => FirebirdStringKonvert::class,
        'IME'            => FirebirdStringKonvert::class,
        'ADRESA'         => FirebirdStringKonvert::class,
        'BRLK'           => FirebirdStringKonvert::class,
        'LICNI_MAIL'     => FirebirdStringKonvert::class,
        'MOBILNI'        => FirebirdStringKonvert::class,
        'POSTBROJ'       => FirebirdStringKonvert::class,
        'DATUM_RODJENJA' => 'datetime',
    ];


    protected $fillable = [
        'WEB_ROLE_ID',
        'HR_PASSWORD'
    ];



    // public $dates = [
    //     'DATUM_RODJENJA',
    // ];

    public $timestamps = false;

    /**
     * Always encrypt the password when it is updated.
     *
     * @param $value
    * @return string
    */
    public function setPasswordAttribute($value)
    {
        $this->superAdmin()
            ? $this->attributes['LOZINKA'] =  Hash::make($value)
            : $this->attributes['HR_PASSWORD'] = Hash::make($value);
    }


    /**
     * Get the password for the user.
     *
     * @return string
     */
    public function getAuthPassword()
    {
        if($this->superAdmin())
            return Hash::make($this->LOZINKA);
        else
            return $this->HR_PASSWORD;
    }

    // za sada vraca samo radnike u radnom odnosu, gleda se radna knjizica
    public static function zaposleni($request)
    {
        $radnici = self::query()->whereHas('radnickaKnjizica', function($q){
            return $q->whereRaw('current_date between coalesce(datum1, current_date) and coalesce(datum2, current_date)');
        });

        if(!is_null($request->get('poslovnica')))
            $radnici->where('IDSEDISTE', $request->get('poslovnica'));

        if(!is_null($request->get('idodeljenje')))
            $radnici->where('IDODELJENJE', $request->get('idodeljenje'));

        return $radnici;
    }

    public static function admini()
    {
        $id = Role::where('ID', 2)->first()->ID;
        return self::zaposleni(request())->where('WEB_ROLE_ID', $id)->get();
    }


    public function role() {
        return $this->belongsTo(Role::class, 'WEB_ROLE_ID', 'ID');
    }

    public function poslovnica()
    {
        return $this->hasOne(Poslovnica::class, 'ID', 'IDSEDISTE')->withDefault();
    }

    public function odeljenje()
    {
        return $this->hasOne(Odeljenje::class, 'IDODELJENJA', 'IDODELJENJE')->withDefault();
    }

    public function zahtevi()
    {
        return $this->hasMany(Zahtev::class, 'SIFRA_RADNIKA', 'SIFRA_RADNIKA');
    }

    public function radnickaKnjizica()
    {
        return $this->hasMany(RadnickaKnjizica::class, 'IDRADNIKA', 'SIFRA_RADNIKA');
    }

    public function obrazovanje()
    {
        return $this->hasOne(Obrazovanje::class, 'SIFRA_NIVOA_KVALIFIKACIJE', 'SIFRA_NIVOA_KVALIFIKACIJE')->withDefault();
    }

    public function opstina()
    {
        return $this->hasOne(Opstina::class, 'SIFRA_OPSTINE', 'SIFRA_OPSTINE')->withDefault();
    }

    public function mesto()
    {
        return $this->hasOne(Mesto::class, 'SIFRA_NASELJA', 'SIFRA_NASELJA')->withDefault();
    }

    public function drzava()
    {
        return $this->hasOne(Drzava::class, 'SIFRA_ZEMLJE', 'SIFRA_ZEMLJE')->withDefault();
    }

    public function odgovornoLice()
    {
        return $this->hasOne(OdgovornoLice::class, 'SIFRA_RADNIKA', 'SIFRA_RADNIKA');
    }

    // public function radnoIskustvo()
    // {
    //     return $this->radnickaKnjizica->filter(function($value, $key){
    //         return $value->U_FIRMI == 0;
    //     });
    // }

    public function trenutnoZaposlenje()
    {
        return $this->radnickaKnjizica()->whereRaw('current_date between coalesce(datum1, current_date) and coalesce(datum2, current_date)') ?? '';
    }

    public function aktivan()
    {
        return count($this->trenutnoZaposlenje()->get()) > 0;
    }

    public function datumZaposlenja()
    {
        return $this->radnickaKnjizica->where('U_FIRMI', 1)->first()?->DATUM1->format('d.m.Y') ?? '';
    }

    public function tipZaposlenja()
    {
        $tip = $this->trenutnoZaposlenje->last()->VRSTA_ODNOSA;

        switch ($tip) {
            case 'NO':
                $tip = 'Neodređeno';
                break;
            case 'OD':
                $tip = 'Određeno,';
                break;
            case 'PP':
                $tip = 'Privremeni i povremeni poslovi,';
                break;
            case 'UD':
                $tip = 'Delo (ugovor o delu),';
                break;
            case 'UD':
                $tip = 'Nepoznato,';
                break;
            default:
                break;
        }

        return $tip;
    }

    /**
    * Proverava da li je korisnik SuperAdmin
    *
    * @return bool
    */
    public function superAdmin() {
        return $this->WEB_ROLE_ID === 1;
    }

    /**
    * Proverava da li je korisnik Admin
    *
    * @return bool
    */
    public function isAdmin() {
        return $this->WEB_ROLE_ID === 2;
    }

    /**
    * Proverava da li je korisnik Menadzer
    *
    * @return bool
    */
    public function isMenadzer(): bool
    {
        return $this->WEB_ROLE_ID === 3;
    }

    /**
    * Proverava da li je korisnik Odgvorno lice
    *
    * @return bool
    */
    public function isOdgovornoLice(): bool
    {
        return OdgovornoLice::where('SIFRA_ODGOVORNOG_LICA', auth()->user()->SIFRA_RADNIKA)->exists();
    }

    /**
    * Proveri da li je korisnik ima odgovorno lice
    *
    *
    * @return bool
    */
    public function imaOdgovornoLice(): bool
    {
        return $this->odgovornoLice ? $this->odgovornoLice->nadredjeni->exists() : false;
    }

    public function avatarUrl($sifra_radnika)
    {
        $putanja = '/'.$sifra_radnika.'.jpg';
        return Storage::disk('avatars')->exists($putanja) ? Storage::disk('avatars')->url($putanja) : '/avatars/no-image.png';
    }

    public static function adminMail()
    {
        return self::where('WEB_ROLE_ID', 2)->select('LICNI_MAIL')->pluck('LICNI_MAIL')->filter();
    }

    public function menadzerMail()
    {
        if($this->odgovornoLice)
            return $this->odgovornoLice->nadredjeni->LICNI_MAIL;
        else
            return $this->odeljenje->menadzer->LICNI_MAIL;
    }
    //ako ce mail dobijati i menadzeri
    // public static function menadzeri()
    // {
    //     return self::where('ROLE_ID', 2)->select('LICNI_MAIL')->get();
    // }

}
