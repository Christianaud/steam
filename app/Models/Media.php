<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Media extends Model
{

    public function jeu()
    {
        return $this->belongsTo(Jeu::class, 'jeu_id');
    }
}
