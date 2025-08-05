<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\ResetPasswordSendRequest;
use App\Models\Radnik;
use Illuminate\Notifications\Notifiable;
use App\Notifications\RecoverPassword;

class ResetPassword extends Controller
{
    use Notifiable;

    public function show()
    {
        return view('auth.reset-password');
    }

    public function routeNotificationForMail() {
        return request()->email;
    }

    public function send(ResetPasswordSendRequest $request)
    {
        $provereno = $request->validated();

        $radnik = Radnik::where('LICNI_MAIL', $provereno['email'])->first();

        if ($radnik) {
            $this->notify(new RecoverPassword($radnik->SIFRA_RADNIKA));
            return back()->with('succes', 'E-mail je poslat na vašu e-mail adresu.');
        } else {
            return back()->with('error', 'E-mail ne postoji u bazi radnika.');
        }
    }
}
