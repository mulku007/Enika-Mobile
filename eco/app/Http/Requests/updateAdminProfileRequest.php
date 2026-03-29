<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class updateAdminProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'date_naiss' => 'required|date',
            'sexe' => ['required', Rule::in(['Homme', 'Femme'])],
            'localisation' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'old_password' => 'nullable|string',
            'password_confirmation' => 'sometimes|required_with:password',
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required' => 'Le champ nom est requis.',
            'nom.max' => 'Le champ nom ne doit pas dépasser :max caractères.',
            'prenom.required' => 'Le champ prénom est requis.',
            'prenom.max' => 'Le champ prénom ne doit pas dépasser :max caractères.',
            'date_naiss.required' => 'Le champ date de naissance est requis.',
            'date_naiss.date' => 'Le champ date de naissance doit être une date valide.',
            'sexe.required' => 'Le champ sexe est requis.',
            'sexe.in' => 'Le champ sexe doit être soit "Homme" ou "Femme".',
            'localisation.required' => 'Le champ localisation est requis.',
            'localisation.max' => 'Le champ localisation ne doit pas dépasser :max caractères.',
            'email.required' => 'Le champ email est requis.',
            'email.email' => 'Le champ email doit être une adresse email valide.',
            'email.max' => 'Le champ email ne doit pas dépasser :max caractères.',
            'password_confirmation.required_with' => 'Le champ confirmation du mot de passe est requis lorsque le champ mot de passe est présent.',

        ];
    }
}
