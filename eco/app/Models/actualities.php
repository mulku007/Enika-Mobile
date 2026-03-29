<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class actualities extends Model
{
    use HasFactory;
    protected $table = 'actualities'; // Nom de la table dans la base de données
    protected $primaryKey = 'id_actuality';

    public $incrementing = false;

    public function groupe()
    {
        return $this->belongsTo(groupes::class, 'groupe_id');
    }
}
