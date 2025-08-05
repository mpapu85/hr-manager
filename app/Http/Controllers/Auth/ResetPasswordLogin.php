<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\ResetPasswordLoginUpdateRequest;
use App\Models\Radnik;
use Illuminate\Http\Request;
use Illuminate\Routing\Exceptions\InvalidSignatureException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\URL;

class ResetPasswordLogin extends Controller
{
    protected $radnik;

    public function __construct(Request $request)
    {
        Auth::logout();

        $sifraRadnika = $request->get('sifra_radnika');
        $this->radnik = Radnik::find($sifraRadnika);
    }

    public function show(Request $request)
    {
        try {
            if (!URL::hasValidSignature($request)) {
                throw new InvalidSignatureException;
            }
        } catch (InvalidSignatureException $e) {
            return redirect()->route('reset-password-login.expire');
        }

        $radnik = $this->radnik?->SIFRA_RADNIKA;
        return view('auth.reset-password-login', compact('radnik'));
    }

    public function update(ResetPasswordLoginUpdateRequest $request)
    {
        $provereno = $request->validated();

        $postojiRadnik = Radnik::where('LICNI_MAIL', $provereno['email'])->first();

        if($this->radnik?->SIFRA_RADNIKA === $postojiRadnik->SIFRA_RADNIKA)
        {
            $postojiRadnik->update([
                'HR_PASSWORD' => Hash::make($provereno['password'])
            ]);
            return redirect('login');
        } else {
            return back()->with('error', 'Vaša e-mail adresa se ne poklapa sa e-mail adresom koja je zatražila promenu lozinke');
        }
    }

    public function expire()
    {
        return view('auth.link-expired');
    }
}
