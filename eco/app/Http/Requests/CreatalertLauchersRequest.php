<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class CreatalertLauchersRequest extends FormRequest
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
            'phone_number' => [
                'required',
                'min:10',
                'max:10',
            ],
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
            'phone_number.required' => 'Le numéro de téléphone est requis.',
            'phone_number.min' => 'Le numéro de téléphone doit comporter :min caractères.',
            'phone_number.max' => 'Le numéro de téléphone doit comporter :max caractères maximum.',
        ];
    }
}
