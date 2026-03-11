<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
//use Illuminate\Validation\Rule;


class MedUpdateRequest extends FormRequest {

    

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array {
        return [
            'nome' => ['required', 'string', 'max:255'],
            'cognome' => ['required', 'string', 'max:255'],
            'data_di_nascita' => ['required', 'date'],
            'genere' => ['required', 'max:255'],
            'indirizzo' => ['required', 'max:255'],
            'telefono' => ['required', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'ruolo' => ['required', 'string', 'max:255'],
            'specializzazione' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'min:4', 'max:255', 'unique:utenti'],
            'password' => ['required', 'confirmed'],
        ];
    }

}