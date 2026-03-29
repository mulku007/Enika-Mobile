<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class alertes extends Model
{
    protected $fillable = ['id_alertes','type_alerte', 'files', 'geo_pointer', 'statut'];

    protected $table = 'alertes'; // Nom de la table dans la base de données
    protected $primaryKey = 'id_alertes';
    public $incrementing = false;

    use HasFactory;
}
