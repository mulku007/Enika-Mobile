<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class createDemandesRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Mettez à true pour autoriser la validation
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'noms' => 'required|max:50|min:2',
            'phone_number' => 'required|min:10|max:10',
            'localisation' => 'required',
            'message' => 'required'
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
            'noms.required' => 'Le nom complet est requis.',
            'noms.min' => 'Le nom doit comporter au moins :min caractères.',
            'phone_number.required' => 'Le numéro de téléphone est requis.',
            'phone_number.min' => 'Le numéro de téléphone doit comporter :min caractères.',
            'phone_number.max' => 'Le numéro de téléphone doit comporter :max caractères.',
            'localisation.required' => 'La localisation est requise.',
            'message.required' => 'Le message est requis.',
        ];
    }
}
