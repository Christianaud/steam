<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Plateforme extends Model
{
    use HasFactory;
    protected $fillable=['nom'];
    //Les plateformes ont plusieurs jeux
    public function jeux()
    {
        return $this->belongsToMany(Jeu::class, 'plateformes_jeux');
    }
}
