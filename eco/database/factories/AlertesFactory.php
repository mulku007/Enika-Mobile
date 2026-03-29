<?php 

// database/factories/AlerteFactory.php

namespace Database\Factories;

use App\Models\alertes;
use Illuminate\Database\Eloquent\Factories\Factory;

class AlertesFactory extends Factory
{
    protected $model = alertes::class;

    public function definition()
    {
        // Génération de coordonnées géographiques (latitude et longitude) aléatoires pour la Côte d'Ivoire
        $latitude = $this->faker->randomFloat(6, 4.369378, 10.736642); // Valeurs approximatives pour la latitude de la Côte d'Ivoire
        $longitude = $this->faker->randomFloat(6, -8.606774, -2.505023); // Valeurs approximatives pour la longitude de la Côte d'Ivoire

        return [
            'id_alertes' => $this->faker->unixTime(),
            'type_alerte' => $this->faker->randomElement(['Ordures', 'Eaux des Regards', 'Caniveaux bouchés','Autres']),
            'files' => $this->faker->word,
            'geo_pointer' => $latitude . ',' . $longitude,
            'statut' => $this->faker->randomElement(['en attente', 'traitée', 'annulée']),
        ];
    }

}
