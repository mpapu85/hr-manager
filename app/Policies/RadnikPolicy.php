<?php

namespace App\Policies;

use App\Models\Radnik;
use Illuminate\Auth\Access\HandlesAuthorization;

class RadnikPolicy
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

    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\Radnik  $radnik
     * @param  \App\Models\Radnik  $radnik
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(Radnik $radnik, Radnik $profil)
    {
        // dd($radnik->isAdmin(), $radnik->SIFRA_RADNIKA, $sifra_radnika);
        return $radnik->isAdmin() || $radnik->superAdmin() || ($radnik->SIFRA_RADNIKA === $profil->SIFRA_RADNIKA);

    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\Radnik  $radnik
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(Radnik $radnik)
    {
        return $radnik->isAdmin() || $radnik->superAdmin();
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\Radnik  $radnik
     * @param  \App\Models\Radnik  $radnik
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(Radnik $radnik)
    {
        return $radnik->isAdmin() || $radnik->superAdmin();
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\Radnik  $radnik
     * @param  \App\Models\Radnik  $radnik
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(Radnik $radnik)
    {
        return $radnik->isAdmin() || $radnik->superAdmin();
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\Radnik  $radnik
     * @param  \App\Models\Radnik  $radnik
     * @return \Illuminate\Auth\Access\Response|bool
     */
    // public function restore(Radnik $radnik)
    // {
    //     //
    // }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\Radnik  $radnik
     * @param  \App\Models\Radnik  $radnik
     * @return \Illuminate\Auth\Access\Response|bool
     */
    // public function forceDelete(Radnik $radnik)
    // {
    //     //
    // }

    /**
     * Determine whether the authenticate user can manage other users.
     *
     * @param  \App\User  $user
     * @return boolean
     */
    public function manageUsers(Radnik $radnik)
    {
        return $radnik->isAdmin() || $radnik->superAdmin();
    }

    public function manageAdmins(Radnik $radnik)
    {
        return $radnik->superAdmin();
    }

    public function manageMenazders(Radnik $radnik)
    {
        return $radnik->isOdgovornoLice();
    }

    public function manageRadnici(Radnik $radnik)
    {
        return $radnik->isMenadzer();
    }
}
