<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Groupe extends Model
{
    protected $fillable = ['code', 'nom', 'session', 'prof_id'];
    //un groupe est supérvisé par un prof
    public function prof()
    {
        return $this->belongsTo(Prof::class, 'prof_id');
    }

    //un groupe peut développé plusieurs jeux
    public function jeux()
    {
        return $this->hasMany(Jeu::class, 'groupe_id');
    }

    // Un groupe peut avoir plusieurs étudiants
    public function etudiants()
    {
        return $this->hasMany(Etudiant::class, 'groupe_id');
    }
}
