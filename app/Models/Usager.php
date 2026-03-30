<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Usager extends Authenticatable
{
    //Un usager peut avoir plusieurs commentaires

    use HasApiTokens,HasFactory, Notifiable;

    protected $fillable = [
        'login',
        'email',
        'password',
        'role',
        'avatar',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
    public function commentaires()
    {
        return $this->hasMany(Commentaire::class);
    }

    public function etudiant()
    {
        return $this->hasOne(Etudiant::class, 'usager_id');
    }
}
