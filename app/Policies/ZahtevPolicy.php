<?php

namespace App\Policies;

use App\Models\Odeljenje;
use App\Models\Radnik;
use App\Models\Zahtev;
use Illuminate\Auth\Access\HandlesAuthorization;

class ZahtevPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     *
     * @param  \App\Models\Radnik  $radnik
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function viewAny(Radnik $radnik)
    {

        return $radnik->isAdmin() || $radnik->superAdmin() || $radnik->isMenadzer() || $radnik->isOdgovornoLice();
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\Radnik  $radnik
     * @param  \App\Models\Zahtev  $zahtev
     * @return \Illuminate\Auth\Access\Response|bool
     */
    // public function view(Radnik $radnik, Zahtev $zahtev)
    public function view(Radnik $radnik)
    {
        // return $radnik->isAdmin() || $radnik->superAdmin() || $radnik->isMenadzer();
        // return $radnik->isAdmin() || $radnik->superAdmin() || $zahtev->SIFRA_RADNIKA === auth()->user();
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\Radnik  $radnik
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(Radnik $radnik)
    {
        return $radnik->isAdmin() || $radnik->superAdmin() || $radnik->isMenadzer();
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\Radnik  $radnik
     * @param  \App\Models\Zahtev  $zahtev
     * @return \Illuminate\Auth\Access\Response|bool
     */
    // public function update(Radnik $radnik, Zahtev $zahtev)
    public function update(Radnik $radnik, Zahtev $zahtev)
    {
        $menadzerOdeljenja = Odeljenje::odeljenjeMenadzer(auth()->user()->SIFRA_RADNIKA)->contains($zahtev->IDODELJENJA);
        $imaZahtev = $radnik->SIFRA_RADNIKA === $zahtev->SIFRA_RADNIKA;

        if($radnik->isAdmin() || $radnik->superAdmin())
            return true;
        elseif($radnik->isMenadzer())
        {
            if($radnik->isOdgovornoLice())
            {
                if($radnik->imaOdgovornoLice())
                    return !$imaZahtev; 
                return $menadzerOdeljenja;
            }

            return $menadzerOdeljenja;
        }
        elseif($radnik->isOdgovornoLice())
            return !$imaZahtev;
        else
            return false;
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\Radnik  $radnik
     * @param  \App\Models\Zahtev  $zahtev
     * @return \Illuminate\Auth\Access\Response|bool
     */
    // public function delete(Radnik $radnik, Zahtev $zahtev)
    public function delete(Radnik $radnik)
    {
        return $radnik->isAdmin() || $radnik->superAdmin();
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\Radnik  $radnik
     * @param  \App\Models\Zahtev  $zahtev
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(Radnik $radnik, Zahtev $zahtev)
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\Radnik  $radnik
     * @param  \App\Models\Zahtev  $zahtev
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(Radnik $radnik, Zahtev $zahtev)
    {
        //
    }
}
