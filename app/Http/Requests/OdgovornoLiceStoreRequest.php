<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OdgovornoLiceStoreRequest extends FormRequest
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
            'sifra_radnika' => ['required', 'exists:TBLRADNICI,SIFRA_RADNIKA', 'integer'],
            'sifra_odgovornog_lica' => ['required', 'exists:TBLRADNICI,SIFRA_RADNIKA', 'integer']
        ];
    }

    public function messages()
    {
        return [
            'sifra_radnika.required' => 'Radnik na koga se odnosi odgovorno lice je obavezno',
            'sifra_radnika.exists' => 'Radnik ne postoji u bazi radnika',
            'sifra_odgovornog_lica.required' => 'Morate odabrati odgovorno lice za radnika',
            'sifra_odgovornog_lica.exists' => 'Odgovorno lice ne postoji u bazi radnika'
        ];

    }
}
