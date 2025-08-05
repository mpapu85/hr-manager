<?php

namespace App\Http\Requests;

use App\Rules\OdabraniDani;
use Illuminate\Foundation\Http\FormRequest;

class ZahtevUpdateRequest extends FormRequest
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
            // 'od_datuma' => ['required', 'date'],
            // 'do_datuma' => ['required', 'date', 'after:od_datuma'],
            'odDoDatum'      => ['required'],
            'razlog'         => ['nullable', 'max:300'],
            'status'         => ['required', 'in:0,1,2'],
            'preostali_dani' => ['nullable'],
            'odbijen_razlog' => ['nullable'],
            'odabrani_dani'  => new OdabraniDani($this->preostali_dani, $this->status)
        ];
    }

    public function messages()
    {
        return [
            'odDoDatum.required' => 'Datum je obavezan!',
            'odabrani_dani.lte'  => 'Broj odabranih dana mora biti jednak ili manji od broja preostalih dana.',
        ];
    }
}
