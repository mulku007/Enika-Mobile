<?php

namespace App\Models;

use App\Models\groupes;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatables;
use Illuminate\Auth\Authenticatable as AuthenticatableTrait;

class moderateurs extends Authenticatables
{
    
    use HasFactory, Notifiable, HasApiTokens;
    use AuthenticatableTrait;

    public function groupe()
    {
        return $this->belongsTo(groupes::class, 'id_groupe', 'id_groupe');
    }

}
