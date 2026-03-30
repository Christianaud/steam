<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Type extends Model
{
    protected $fillable = ['nom'];
    //un type est pour un jeu
    public function jeux(){
        return $this->hasMany(Jeu::class, 'type_id');
    }
}
