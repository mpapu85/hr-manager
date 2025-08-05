<?php

namespace App\Http\Controllers;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;

use App\Models\Role;
use App\Policies\RolePolicy;
use Illuminate\Support\Facades\DB;


// za sada se ne koristi
class RoleController extends Controller
{
    public function index(Role $model)
    {
        $this->authorize('manage-users', Radnik::class);
        return view('laravel.role.index', ['roles' => $model->all()]);
    }

    public function create(Role $model)
    {
        return view('laravel.role.create');
    }

    public function store(Request $request)
    {
        $attributes = $request->validate([
            'name' => 'required|unique:roles',
            'description' => 'required|max:255'
        ]);

        Role::create([
            'ID' => $this->getId(),
            'NAZIV' => $attributes['name'],
            'OPIS' => $attributes['description']
        ]);

        return redirect()->route('role-management')->with('succes', 'Role succesfully added');
    }


    public function edit($id)
    {
        $role = Role::find($id);
        return view('laravel.role.edit', compact('role'));
    }

    public function update($id)
    {
        $this->authorize('manage-users', Radnik::class);
        $role = Role::find($id);

        $attributes = request()->validate([
            'name' => ['required',  Rule::unique('roles')->ignore($role->id)],
            'description' => 'required'
        ]);

        $role->update($attributes);

        return redirect()->route('role-management')->with('succes', 'Role succesfully updated');
    }

    public function destroy($id)
    {
        $this->authorize('manage-users', Radnik::class);
        $role = Role::find($id);
        // check if it the role attached to an user
        if (!$role->radnici->isEmpty()) {
            return redirect()->route('role-management')->with('error', 'This role has users attached and can\'t be deleted.');
        }
        $role->delete();
        return redirect()->route('role-management')->with('succes', 'The role was succesfully deleted');
    }

    private function getId()
    {
        $gen = DB::table('SP_GEN_TBL_WEB_GODISNJI_ROLES_I')->first();
        return $gen->ID;
    }
}
