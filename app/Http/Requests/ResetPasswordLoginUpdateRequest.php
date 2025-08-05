<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ResetPasswordLoginUpdateRequest extends FormRequest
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
            'email' => ['required'],
            'password' => ['required', 'min:5'],
            'confirm-password' => ['same:password']
        ];
    }

    public function messages()
    {
        return [
            'email.required' => 'Polje email je obavezno.',
            'password.required' => 'Polje lozinka je obavezno.',
            'password.min' => 'Polje lozinka mora sadržati najmanje 5 karaktera.',
            'confirm-password.same' => 'Lozinka za potvrdu i lozinka moraju se podudarati.'
        ];
    }
}
