<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class createAdhesionsRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'noms' => 'required|max:50',
            'phone_number' => 'required|max:10|min:10',
            'message' => 'required',
        ];
    }


    /**
     * Get custom validation messages for specific rules.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'noms.required' => 'Le champ Nom et prénom est obligatoire.',
            'noms.max' => 'Le champ Nom et prénom ne doit pas dépasser :max caractères.',
            'phone_number.required' => 'Le champ Numéro de téléphone est obligatoire.',
            'phone_number.max' => 'Entre un numéro de téléphone à 10 chifres.',
            'phone_number.min' => 'Entre un numéro de téléphone à 10 chifres.',
            'message.required' => 'Le champ Pourquoi adhérer vous à ce groupe est obligatoire.',
        ];
    }
}
