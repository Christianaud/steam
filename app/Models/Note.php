<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Note extends Model
{

      protected $fillable = ['note', 'prof_id', 'jeu_id'];
    //Un prof accorde une seule note
    public function prof(){
        return $this->belongsTo(Prof::class, 'prof_id');
    }

    public function jeu(){
        return $this->belongsTo(Jeu::class, 'jeu_id');
    }

}
