<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    /**
     * Display login page.
     *
     * @return Renderable
    */
    public function show()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required'],
            'password' => ['required'],
        ],[
            'email.required' => 'Polje email je obavezno.',
            'password.required' => 'Polje lozinka je obavezno.',
        ]);

        $tip = filter_var($request->email, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        if ($tip == 'email') {
            $credentials['email'] = $request->email;
            unset($credentials['username']);
        } else {
            $credentials['username'] = $request->email;
            unset($credentials['email']);
        }

        if(isset($credentials['username']))
        {
            if (Auth::attemptWhen(['KORISNICKO_IME' => $credentials['username'], 'password' =>  $credentials['password']], function($radnik){
                return $radnik->superAdmin();
            }))
            {
                $request->session()->regenerate();

                return redirect()->intended('/');
            }
        }
        else{
            if (Auth::attemptWhen(['LICNI_MAIL' => $credentials['email'], 'password' =>  $credentials['password']], function($radnik){
                return $radnik->aktivan() || $radnik->isAdmin();
            }))
            {
                $request->session()->regenerate();

                return redirect()->intended('/');
            }
        }

        return back()->withErrors([
            'email' => 'Navedeni akreditivi ne odgovaraju našoj evidenciji.',
        ]);
    }

    /**
     * Get the login username to be used by the controller.
     *
     * @return string
     */
    public function username()
    {
        return 'KORISNICKO_IME';
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
