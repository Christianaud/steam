<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Jeu;

class JeuAPIController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Si vous voulez sélectionner des colonnes spécifiques :
    $jeux = Jeu::select([
        'id', 
        'titre', 
        'description', 
        'dateSortie', 
        'url_telechargement', 
        'groupe_id', 
        'type_id',
        'created_at',
        'updated_at'
    ])->get();
        return response()->json($jeux);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Jeu $jeu)
    {
        //
        $jeu->load([ 
            'categories' => function ($q) {
                $q->select('categories.id', 'categories.nom'); // Spécifiez la table
            },
            'modes' => function ($q) {
                $q->select('modes.id', 'modes.nom');
            },
            'plateformes' => function ($q) {
                $q->select('plateformes.id', 'plateformes.nom');
            },
            'genres' => function ($q) {
                $q->select('genres.id', 'genres.nom');
            },
            'groupe' => function ($q) {
                $q->select('id', 'nom');
            },
            'developpeurs' => function ($q) {
                $q->select('etudiants.id', 'nom', 'prenom', 'groupe_id');
            },
            'note' => function ($q) {
                $q->select('id', 'note', 'prof_id', 'jeu_id')
                    ->with(['prof' => function ($q) {
                    $q->select('id', 'nom', 'prenom');
                }]);
            },
            
            'media' => function ($q) {
                $q->select('id', 'jeu_id', 'imagePrincipal', 'image1', 'image2', 'image3', 'image4', 'image5', 'demoVideo', 'logoJeu');
            }
        ]);

    return response()->json($jeu);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
