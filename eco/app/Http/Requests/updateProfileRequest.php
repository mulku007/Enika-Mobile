<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class updateProfileRequest extends FormRequest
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
            'noms' => 'required|string|max:255',
            'phone_number' => 'required|string|max:255',
            'old_password' => 'required|string|min:6',
            'password_confirmation' => 'sometimes|required_with:password',
        ];
    }


    /**
     * Get the validation messages that apply to the request.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'noms.required' => 'Le champ nom est requis.',
            'noms.max' => 'Le champ nom ne doit pas dépasser :max caractères.',
            'phone_number.required' => 'Le champ numéro de téléphone est requis.',
            'phone_number.max' => 'Le champ numéro de téléphone ne doit pas dépasser :max caractères.',
            'old_password.required' => 'Le champ mot de passe est requis',
            'old_password.min' => 'Le champ mot de passe doit avoir au moins :min caractères.',
            'password_confirmation.required_with' => 'Le champ confirmation du mot de passe est requis lorsque le champ mot de passe est présent.',
             ];
    }

}
