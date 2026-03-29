<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Auth\Authenticatable as AuthenticatableTrait;
use Illuminate\Foundation\Auth\User as Authenticatables;


// class admins extends Model
// {
//     use HasFactory, Notifiable, HasApiTokens;
//     use AuthenticatableTrait;
// }

class admins extends Authenticatables
{
     use HasFactory, Notifiable, HasApiTokens;
     use AuthenticatableTrait;
}
