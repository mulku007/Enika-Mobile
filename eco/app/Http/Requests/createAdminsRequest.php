<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class createAdminsRequest extends FormRequest
{
    /**
     * Détermine si l'utilisateur est autorisé à effectuer cette requête.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Obtient les règles de validation qui s'appliquent à la requête.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'nom' => 'required|max:50|min:2',
            'prenom' => 'required|max:50|min:2',
            'date_naiss' => 'required|date',
            'sexe' => 'required|in:Homme,Femme',
            'localisation' => 'required',
            'role' => 'required|in:Super Admin,Moderateur',
            'email' => 'required|email|unique:admins',
            'password' => 'required|min:6|confirmed',
            'password_confirmation' => 'same:password',
        ];
    }

    /**
     * Obtient les messages d'erreur pour les règles de validation définies.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'nom.required' => 'Le nom est requis.',
            'nom.min' => 'Le nom doit comporter au moins :min caractères.',
            'nom.max' => 'Le nom ne peut pas dépasser :max caractères.',
            'prenom.required' => 'Le prénom est requis.',
            'prenom.min' => 'Le prénom doit comporter au moins :min caractères.',
            'prenom.max' => 'Le prénom ne peut pas dépasser :max caractères.',
            'date_naiss.required' => 'La date de naissance est requise.',
            'date_naiss.date' => 'La date de naissance doit être une date valide.',
            'sexe.required' => 'Le sexe est requis.',
            'sexe.in' => 'Le sexe doit être soit "Homme" soit "Femme".',
            'localisation.required' => 'La localisation est requise.',
            'role.required' => 'Le rôle est requis.',
            'role.in' => 'Le rôle doit être soit "Super Admin" soit "Moderateur".',
            'email.required' => 'L\'adresse email est requise.',
            'email.email' => 'L\'adresse email doit être une adresse email valide.',
            'email.unique' => 'Cette adresse email est déjà utilisée par un autre administrateur.',
            'password.required' => 'Le mot de passe est requis.',
            'password.min' => 'Le mot de passe doit comporter au moins :min caractères.',
            'password.confirmed' => 'Les mots de passe ne correspondent pas.',
            'password_confirmation.same' => 'La confirmation du mot de passe ne correspond pas.',
        ];
    }
}
