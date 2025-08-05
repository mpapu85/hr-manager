<?php

namespace App\Http\Requests;

use App\Rules\OdabraniDani;
use Illuminate\Foundation\Http\FormRequest;

class ZahtevStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'sifra_radnika'   => ['required', 'integer'],
            'broj_obracuna'   => ['required', 'integer'],
            'godina_obracuna' => ['required', 'integer'],
            'odDoDatum'       => ['required'],
            'razlog'          => ['nullable', 'max:300'],
            'preostali_dani'  => ['nullable', 'gt:0'],
            // 'odabrani_dani'   => ['lte: preostali_dani', 'nullable']
            'odabrani_dani'   => new OdabraniDani($this->preostali_dani, null)
        ];
    }

    public function messages()
    {
        return [
            'godina_obracuna.required' => 'Vrsta obračuna je obavezno!',
            'odDoDatum.required'       => 'Od do datum je obavezan!',
            'razlog'                   => 'Razlog max 300 karaktera!',
            'odabrani_dani.lte'        => 'Broj odabranih dana mora biti jednak ili manji od broaja preostalih dana.',
            'preostali_dani.gt'        => 'Nemate više preostalih dana na raspolaganju.'
        ];
    }
}
