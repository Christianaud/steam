<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    protected $table = 'medias'; 

    protected $fillable = [
        'imagePrincipal', 'image1', 'image2', 'image3', 'image4', 'image5', 
        'demoVideo', 'logoJeu', 'jeu_id'
    ];

    // les medias ont plusieurs jeux
    public function jeu()
    {
        return $this->belongsTo(Jeu::class, 'jeu_id');
    }
}
