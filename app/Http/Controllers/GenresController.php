<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Genre;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\GenreRequest;

class GenresController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return View('creations.createGenre');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(GenreRequest $request)// ca marche
    {
        try{
            $genre= new Genre($request-> all());
            $genre->save(); 
            
        } catch(\Throwable $e){
            Log::debug($e);
        }
        return redirect()->route('jeux.administrer')->with('success', 'Genre ajouté avec succès !');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit()
    {
        //
        $genres = Genre::all();
        return View('update.genreModifier', compact('genres'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(GenreRequest $request, Genre $genre)
    {
        try {
            $genre->nom = $request->nom;
            $genre->save();
            return redirect()
                ->route('jeux.administrer')
                ->with('success', 'Le genre a été modifié avec succès !');
        } catch (\Throwable $e) {
            Log::debug($e);
            return redirect()->route('jeux.administrer')->withErrors(['Le genre n\'a pas fonctionné']);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try{
            $genre = Genre::findOrFail($id);

            $genre->jeux()->detach();

            $genre->delete();

            return redirect()->route('jeux.administrer')->with('success', 'Le genre a été supprimé.');
        } catch(\Throwable $e) {
            Log::error('Erreur lors de la suppression de genre :', ['id' => $id, 'erreur' => $e->getMessage()]);
            return redirect()->route('jeux.administrer')->with('error', 'Impossible de supprimer le jeu.');
        }

    }

    public function allerVersSupprimer() // va vers le site original du jeu
    {    
        $genres = Genre::all();
        return view('delete.deleteGenre', compact('genres'));
    }
}
