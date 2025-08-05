<?php

namespace App\Policies;

use App\Models\Radnik;
use App\Models\SuperAdmin;
use Illuminate\Auth\Access\HandlesAuthorization;

class SuperAdminPolicy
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
        //
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\Radnik  $radnik
     * @param  \App\Models\SuperAdmin  $superAdmin
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(Radnik $radnik, SuperAdmin $superAdmin)
    {
        //
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\Radnik  $radnik
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(Radnik $radnik)
    {
        //
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\Radnik  $radnik
     * @param  \App\Models\SuperAdmin  $superAdmin
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(Radnik $radnik, SuperAdmin $superAdmin)
    {
        //
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\Radnik  $radnik
     * @param  \App\Models\SuperAdmin  $superAdmin
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(Radnik $radnik, SuperAdmin $superAdmin)
    {
        //
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\Radnik  $radnik
     * @param  \App\Models\SuperAdmin  $superAdmin
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(Radnik $radnik, SuperAdmin $superAdmin)
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\Radnik  $radnik
     * @param  \App\Models\SuperAdmin  $superAdmin
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(Radnik $radnik, SuperAdmin $superAdmin)
    {
        //
    }
}
