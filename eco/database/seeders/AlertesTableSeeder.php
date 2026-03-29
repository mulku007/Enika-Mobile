<?php

namespace Database\Seeders;

use App\Models\alertes;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AlertesTableSeeder extends Seeder
{
    public function run()
    {
        // Crée 50 alertes en utilisant l'usine AlerteFactory
        alertes::factory()->count(200)->create();
    }

}
