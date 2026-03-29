<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class groupes extends Model
{
    use HasFactory;


    protected $table = 'groupes'; // Nom de la table dans la base de données
    protected $primaryKey = 'id_groupe';
    public $incrementing = false;

    // Relation "Un à Plusieurs" inverse avec le modèle "Adhesion"
    public function adhesions()
    {
        return $this->hasMany(adhesions::class, 'groupe_id', 'groupe_id');
    }

    public function moderateur()
    {
        return $this->hasMany(moderateurs::class, 'groupe_id', 'groupe_id');
    }

    


    
}
