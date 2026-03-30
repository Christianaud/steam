<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categorie;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\CategorieRequest;

class CategoriesController extends Controller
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
        return View ('creations.createCategorie');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CategorieRequest $request) // cette request fonctionne
    {
        try{
            $categorie= new Categorie($request-> all());
            $categorie->save(); 
            
        } catch(\Throwable $e){
            Log::debug($e);
        }
        return redirect()->route('jeux.administrer')->with('success', 'Catégorie a été ajouté avec succès !');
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
        $categories = Categorie::all();
        return view('update.categorieModifier', compact('categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CategorieRequest $request, Categorie $categorie)
    {
        try{
            $categorie->nom = $request->nom;
            $categorie->save();
            return redirect()
                ->route('jeux.admin')
                ->with('success', 'Le categorie a été modifié avec succès !');
        } catch (\Throwable $e){
            Log::debug($e);
            return redirect()->route('jeux.administrer')->withErrors(['La modification n\'a pas fonctionné']);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try{
            $categorie = Categorie::findOrFail($id);

            $categorie->jeux()->detach();

            $categorie->delete();

            return redirect()->route('jeux.administrer')->with('success', 'Le categorie a été supprimé.');
        } catch(\Throwable $e) {
            Log::error('Erreur lors de la suppression de categorie :', ['id' => $id, 'erreur' => $e->getMessage()]);
            return redirect()->route('jeux.administrer')->with('error', 'Impossible de supprimer le categorie.');
        }
    }

    public function allerVersSupprimer() // va vers le site original du jeu
    {    
        $categories = Categorie::all();
        return view('delete.deleteCategorie', compact('categories'));
    }
}
