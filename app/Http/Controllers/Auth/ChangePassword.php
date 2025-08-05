<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;

// use App\Models\User;
use App\Models\Radnik;

class ChangePassword extends Controller
{


    public function __construct()
    {
        // $sifraRadnika = intval(request()->SIFRA_RADNIKA);

        // $sifraRadnika = auth()->user()->SIFRA_RADNIKA;
        // $this->user = Radnik::find($sifraRadnika);
        // dd($sifraRadnika);

        // Auth::logout();
    }

    public function show()
    {
        $sifraRadnika = auth()->user()->SIFRA_RADNIKA;
        $mail = Radnik::find($sifraRadnika)->LICNI_MAIL;
        // dd($radnik);
        return view('auth.change-password', ['mail' => $mail]);
    }

    public function update(Request $request)
    {
        $attributes = $request->validate([
            'email' => ['required'],
            'password' => ['required', 'min:5'],
            'confirm-password' => ['same:password']
        ]);

        $existingUser = Radnik::where('LICNI_MAIL', $attributes['email'])->first();

        if ($existingUser) {
            // dd($attributes['password']);
            $existingUser->update([
                'HR_PASSWORD' => Hash::make($attributes['password'])
            ]);
            // dd('test');
            Auth::logout();
            return redirect('login');

        } else {
            return back()->with('error', 'Unet email se ne slaze sa emailom koji je zatrazio promenu lozinke');
        }
    }

    public function getHashPass()
    {

        $allUsers = Radnik::all();

        foreach ($allUsers as $user)
        {
            $user->update([
                'HR_PASSWORD' => Hash::make($user->JMBG)
            ]);
        }
        Auth::logout();
        return redirect('login');
    }

}
