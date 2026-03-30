<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Genre extends Model
{
    use HasFactory;
    protected $fillable=['nom'];
    // une genre peut avoir plusieurs jeux
    public function jeux()
    {
        return $this->belongsToMany(Jeu::class, 'genres_jeux');
    }
}
