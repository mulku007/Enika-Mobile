<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateAlerteRequest extends FormRequest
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
            'type_alerte' => 'required', // Le champ type_alerte est requis
            'images' => 'required|array', // Le champ images doit être un tableau
            'images.*' => 'image|mimes:jpeg,png,jpg|max:2048', // Chaque image doit être de type jpeg, png, jpg et de taille maximale 2Mo (2048 Ko)
            'geo_pointer' => 'required|string|max:50', // Le champ geo_pointer est requis et doit être une chaîne de caractères avec une longueur maximale de 50
            // Ajoutez d'autres règles de validation pour les autres champs du formulaire si nécessaire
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
            'images.array' => 'Les fichiers doivent être un tableau.',
            'type_alerte.required' => 'Veuillez sélectionner le type d\'alertes.',
            'images.required' => 'Ajouter des images pour votre alerte.',
            'images.*.image' => 'Le champ "images" doit être une image.',
            'images.*.mimes' => 'Les images doivent être de type jpeg, png ou jpg.',
            'images.*.max' => 'Chaque image ne peut pas dépasser 2Mo (2048 Ko).',
            'geo_pointer.required' => 'Veuillez activer votre position géographique.',
            'geo_pointer.string' => 'Le champ "geo_pointer" doit être une chaîne de caractères.',
            'geo_pointer.max' => 'Le champ "geo_pointer" ne peut pas dépasser :max caractères.',
            // Ajoutez d'autres messages d'erreur pour les autres règles de validation si nécessaire
        ];
    }
}
