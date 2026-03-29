<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateActualitiesRequest extends FormRequest
{
/**
     * Détermine si l'utilisateur est autorisé à effectuer cette demande.
     *
     * @return bool
     */
    public function authorize()
    {
        return true; // Modifier à "true" si vous avez une logique d'autorisation spécifique
    }

    /**
     * Récupère les règles de validation qui s'appliquent à la demande.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'titre' => 'required|max:50',
            'date' => 'required',
            'images' => 'required|image|mimes:jpeg,png,jpg|max:2048', // Valide l'image comme avant
            'description' => 'required',
        ];
    }

    /**
     * Récupère les messages d'erreur qui correspondent aux règles de validation.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'titre.required' => 'Le titre est requis.',
            'titre.max' => 'Le titre ne peut pas dépasser 50 caractères.',
            'date.required' => 'La date est requise.',
            'images.required' => 'La date est requise.',
            'images.image' => 'Le fichier doit être une image.', // Modifié pour ne pas inclure *.*
            'images.mimes' => 'Les formats d\'image acceptés sont jpeg, png et jpg.',
            'images.max' => 'La taille maximale de l\'image est de 2048 ko.',
            'description.required' => 'La description est requise.',
        ];
    }
}
