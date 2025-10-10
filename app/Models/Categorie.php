<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    protected $noms = ['nom'];

    public function jeux()
    {
        return $this->belongsToMany(Jeu::class, 'categories_jeux');
    }
}
