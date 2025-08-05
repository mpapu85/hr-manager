<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdminStoreRequest;
use Illuminate\Http\Request;
use App\Models\Radnik;
use App\Models\Role;
use Illuminate\Auth\Events\Validated;

class AdminController extends Controller
{
    public function index()
    {
        $this->authorize('manage-users', Radnik::class);
        return view('laravel.admin.index', ['admini' => Radnik::admini()]);
    }

    public function create()
    {
        $this->authorize('manage-users', Radnik::class);
        return view('laravel.admin.create', ['radnici' => Radnik::zaposleni(request())->get(), 'role' => Role::where('ID', 2)->first()]);
    }

    public function store(AdminStoreRequest $request)
    {
        $podaci = $request->validated();

        Radnik::find($podaci['radnik'])->update([
           'WEB_ROLE_ID' => $podaci['role']
        ]);

        return redirect()->route('admin-management')->with('succes', 'Admin korisnik je uspešno dodeljen.');
    }

    public function destroy($sifra_radnika)
    {
        $radnik = Radnik::find($sifra_radnika);
        $radnik->update([
            'WEB_ROLE_ID' => null
        ]);

        return redirect()->route('admin-management')->with('succes', 'Admin je uspešno obrisan.');
    }


}
