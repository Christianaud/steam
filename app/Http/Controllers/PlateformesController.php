<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Log;
use App\Models\Plateforme;
use App\Http\Requests\PlateformeRequest;

class PlateformesController extends Controller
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
        return View('creations.createPlateforme');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PlateformeRequest $request)
    {
        try{
            $plateforme= new Plateforme($request-> all());
            $plateforme->save(); 
            
        } catch(\Throwable $e){
            Log::debug($e);
        }
        return redirect()->route('jeux.administrer')->with('success', 'Plateforme ajouté avec succès !');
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
        $plateformes = Plateforme::all();
        return View('update.plateformeModifier', compact('plateformes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PlateformeRequest $request, Plateforme $plateforme)
    {
        try{
            $plateforme->nom = $request->nom;
            $plateforme->save();
            return redirect()
                ->route('jeux.index')
                ->with('success', 'Le plateforme a été modifié avec succès !');
        } catch (\Throwable $e){
            Log::debug($e);
            return redirect()->route('jeux.administrer')->withErrors(['La plateforme n\'a pas fonctionné']);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try{
            $plateforme = Plateforme::findOrFail($id);

            $plateforme->jeux()->detach();

            $plateforme->delete();

            return redirect()->route('jeux.administrer')->with('success', 'Le plateforme a été supprimé.');
        } catch(\Throwable $e) {
            Log::error('Erreur lors de la suppression de plateforme :', ['id' => $id, 'erreur' => $e->getMessage()]);
            return redirect()->route('jeux.administrer')->with('error', 'Impossible de supprimer le plateforme.');
        }
    }

    public function allerVersSupprimer() // va vers le site original du jeu
    {    
        $plateformes = Plateforme::all();
        return view('delete.deletePlateforme', compact('plateformes'));
    }
}
