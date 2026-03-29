<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class adhesions extends Model
{
    use HasFactory;


    protected $table = 'adhesions'; // Nom de la table dans la base de données
    protected $primaryKey = 'id_adhesion';

    public $incrementing = false;

    // Relation "Un à Plusieurs" avec le modèle "Groupe"
    public function groupe()
    {
        return $this->belongsTo(groupes::class, 'id_groupe', 'id_groupe');
    }
}
