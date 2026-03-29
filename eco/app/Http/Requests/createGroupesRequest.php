<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class createGroupesRequest extends FormRequest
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
    public function rules()
    {
        return [
            'nom' => 'required|max:50',
            'taches' => 'required|max:100',
            'id_prestataire' => 'required|max:255',
            'localite' => 'required|max:255',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'nom.required' => 'Le champ nom du groupe est obligatoire.',
            'nom.max' => 'Le champ nom ne doit pas dépasser :max caractères.',
            'taches.required' => 'Le champ taches est obligatoire.',
            'taches.max' => 'Le champ taches ne doit pas dépasser :max caractères.',
            'localite.required' => 'Le champ localite est obligatoire.',
            'localite.max' => 'Le champ localite ne doit pas dépasser :max caractères.',
            'id_prestataire.required' => 'Le champ id_prestataire est obligatoire.',
            'id_prestataire.max' => 'Le champ id_prestataire ne doit pas dépasser :max caractères.',
        ];
    }
}
