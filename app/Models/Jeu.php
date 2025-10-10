<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jeu extends Model
{
    protected $table = 'jeux';


    public function professeur(){
        return $this->belongsTo(Professeur::class);
    }

    public function programmeurs(){
        return $this->belongsToMany(Etudiant::class, 'etudiant_id');
    }

    public function types()
    {
        return $this->belongsTo(Type::class, 'type_id');
    }

    public function categories()
    {
        return $this->belongsToMany(Categorie::class, 'categories_jeux');
    }

    public function medias(){
        return $this->hasMany(Media::class, 'media_id');
    }
}
