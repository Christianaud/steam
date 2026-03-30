<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model
{

    protected $fillable = [
        'nom',
        'prenom', 
        'groupe_id',
        'usager_id',
    ];
    //Les étudiants peuvent coder plusieurs jeux
    public function jeux(){
        return $this->belongsToMany(Jeu::class, 'jeux_etudiants');
    }

    public function groupe()
    {
        return $this->belongsTo(Groupe::class, 'groupe_id');
    }

    public function usager()
    {
        return $this->belongsTo(Usager::class);
    }
}
