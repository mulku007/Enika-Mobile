<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class CreateModerateurRequest extends FormRequest
{
   /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'noms' => 'required|max:255',
            'phone_number' => [
                'required',
                'max:15',
                'min:10',
                Rule::unique('moderateurs')->ignore($this->moderateur), // Remplace 'nom_de_ta_table' par le nom de ta table de modérateurs
            ],
            'password' => 'required|min:6|confirmed',
            'id_groupe' => [
                'required',
                Rule::exists('groupes', 'id_groupe'), // Vérifie que l'id_groupe existe dans la table "groupes"
            ],
    
            'password_confirmation' => 'same:password',
        ];
    }

    /**
     * Get the validation messages that apply to the request.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'noms.required' => 'Le nom du modérateur est requis.',
            'noms.max' => 'Le nom du modérateur ne doit pas dépasser :max caractères.',
            'phone_number.required' => 'Le numéro de téléphone est requis.',
            'phone_number.max' => 'Le numéro de téléphone ne doit pas dépasser :max caractères.',
            'phone_number.min' => 'Le numéro de téléphone doit comporter au moins :min caractères.',
            'password.required' => 'Le mot de passe est requis.',
            'id_groupe.exists' => 'L\'identifiant du groupe spécifié n\'existe pas !',
            'phone_number.unique' => 'Ce numéro de téléphone est déjà associé à un modérateur existant.',
            'password.min' => 'Le mot de passe doit comporter au moins :min caractères.',
            'password.confirmed' => 'Le mot de passe ne correspond pas à la confirmation.',

        ];
    }
}
