<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commentaire extends Model
{
    protected $fillable = ['contenu','satisfactionEtoile', 'usager_id', 'jeu_id']; 
    //Un commentaire appartient à un jeu
    public function jeu()
    {
        return $this->belongsTo(Jeu::class);
    }

    //un commentaire appartient à un seul usager
    public function usagers(){
        return $this->belongsTo(Usager::class, 'usager_id');
    }
}
