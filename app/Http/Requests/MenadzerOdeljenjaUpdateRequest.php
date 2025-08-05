<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MenadzerOdeljenjaUpdateRequest extends FormRequest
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
            'radnik' => ['nullable', 'exists:TBLRADNICI,SIFRA_RADNIKA']
        ];
    }

    public function messages()
    {
        return [
            'radnik.exists' => 'Odabrani radnik ne postoji u bazi radnika.'
        ];
    }
}
