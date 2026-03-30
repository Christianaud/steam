<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Mode extends Model
{
    use HasFactory;
    protected $fillable=['nom'];
    // les modes ont plusieurs jeux
    public function jeux()
    {
        return $this->belongsToMany(Jeu::class, 'modes_jeux');
    }
}
