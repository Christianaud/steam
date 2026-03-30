<?php

namespace App\Http\Controllers;
use App\Models\Prof;
use App\Models\Groupe;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\GroupeRequest;
use Illuminate\Http\Request;
use PhpParser\Node\Stmt\TryCatch;

class GroupesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $groupes = Groupe::all();
        return view('update.showGroupe', compact('groupes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $profs = Prof::all();
    return view('creations.createGroupe', compact('profs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(GroupeRequest $request)
    {
        try {
            $groupe = new Groupe ($request->all());
            $groupe->save();
             
        } catch (\Throwable $th) {
            Log::debug($th);
        }

        return redirect()->route('jeux.administrer')->with('success', 'Groupe créé.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Groupe $groupe)
    {
        $profs = Prof::all();
        return view('update.updateGroupe', compact('groupe', 'profs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(GroupeRequest $request, Groupe $groupe)
    {
        try {
            $groupe->nom = $request->nom;
            $groupe->prof_id = $request->prof_id ?: null; // null si aucun prof choisi
            $groupe->save();
        } catch (\Throwable $th) {
            Log::debug($th);
            return redirect()->back()->withErrors('Erreur lors de la modification du groupe.');
        }

        return redirect()->route('jeux.administrer')->with('success', 'Groupe modifié avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $groupe = Groupe::findOrFail($id);
        //// 1. Détacher tous les jeux appartenant à ce groupe
    foreach ($groupe->jeux as $jeu) {
        $jeu->groupe_id = null;  
        $jeu->save();
    }

    // 2. Détacher tous les étudiants liés à ce groupe
    foreach ($groupe->etudiants as $etudiant) {
        $etudiant->groupe_id = null;
        $etudiant->save();
    }

    // 2. Supprimer le groupe
    $groupe->delete();

    return redirect()->route('jeux.administrer')
                     ->with('success', 'Le groupe a été supprimé avec succès.');
    }

    public function allerVersSupprimer(){
        $groupes = Groupe::all();
        $profs = Prof::all();
        return view('delete.deleteGroupe', compact('groupes', 'profs'));
    }
}
