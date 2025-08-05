<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AdminStoreRequest extends FormRequest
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
            'role'   => ['required', 'exists:TBL_WEB_GODISNJI_ROLES,ID'],
            'radnik' => ['required', 'exists:TBLRADNICI,SIFRA_RADNIKA']
        ];
    }

    public function messages()
    {
        return [
            'role.exists'   => 'Pravo ne postoji u bazi rola',
            'radnik.exists' => 'Odabrani radnik ne postoji u bazi radnika.'
        ];
    }
}
