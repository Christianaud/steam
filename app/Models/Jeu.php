<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Jeu extends Model
{
    // creation de jeu

    use HasFactory;
    protected $fillable=['titre', 'description', 'dateSortie', 'url_telechargement', 'type_id', 'groupe_id'];

    protected $table = 'jeux';

    //un jeu a un seul type
    public function types()
    {
        return $this->belongsTo(Type::class, 'type_id');
    }

    //un jeu a plusieurs catégories
    public function categories()
    {
        return $this->belongsToMany(Categorie::class, 'categories_jeux');
    }

    // Un jeu a un media
    public function media(){
        return $this->hasOne(Media::class, 'jeu_id');
    }

    //un jeu a plusieurs genres
    public function genres()
    {
        return $this->belongsToMany(Genre::class, 'genres_jeux');
    }

    // Un jeu a plusieurs modes
    public function modes()
    {
        return $this->belongsToMany(Mode::class, 'modes_jeux');
    }

    // un jeu a plusieurs plateformes
    public function plateformes()
    {
        return $this->belongsToMany(Plateforme::class, 'plateformes_jeux');
    }

    // un jeu a plusieurs developpeurs
    public function developpeurs(){
        return $this->belongsToMany(Etudiant::class,'jeux_etudiants');
    }

    // Un jeu est développé par un seul groupe
    public function groupe()
    {
        return $this->belongsTo(Groupe::class, 'groupe_id');
    }

    //Un jeu a un seule note
    public function note(){
        return $this->hasOne(Note::class, 'jeu_id');
    }

    // Un jeu a plusieurs commentaires
    public function commentaires()
    {
        return $this->hasMany(Commentaire::class);
    }

    public function estDeveloppeur($etudiant)
{
    // Vérifie si l'étudiant est dans la collection des développeurs du jeu
    return $this->developpeurs->contains('id' ,$etudiant->id);
}
}
