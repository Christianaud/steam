<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Prof extends Model 
{

    protected $table = 'profs';

    protected $fillable = ['nom', 'prenom'];
    
    // Un prof peut avoir plusieurs groupes
    public function groupes()
    {
        return $this->hasMany(Groupe::class, 'prof_id');
    }

    // Les jeux supervisés indirectement via les groupes
    public function jeuxSupervises()
    {
        return $this->hasManyThrough(Jeu::class, Groupe::class, 'prof_id', 'groupe_id');
    }

    // un prof peut donner plusieurs notes
    public function notes(){
        return $this->hasMany(Note::class);
    }
}