<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Etudiant;
use App\Models\Groupe;
use App\Models\Usager;
use Illuminate\Support\Facades\Hash;

use Illuminate\Support\Facades\Log;
use App\Http\Requests\EtudiantRequest;

class EtudiantsController extends Controller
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
        $groupes = Groupe::orderBy('nom')->get();
        return view('creations.createEtudiants', compact('groupes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EtudiantRequest $request)
{
    try {
        Log::debug('STORE - Données reçues:', $request->all());

        // Créer l'usager si email fourni
        $usagerId = null;
        if ($request->filled('email')) {
            $usager = Usager::create([
                'email' => $request->email,
                'password' => Hash::make('password123'),
                'role' => 'etudiant',
            ]);
            $usagerId = $usager->id;
            Log::debug(' USAGER CRÉÉ:', ['id' => $usager->id]);
        }

        // Créer l'étudiant
        $etudiant = Etudiant::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'groupe_id' => $request->groupe_id,
            'usager_id' => $usagerId,
        ]);

        Log::debug(' ETUDIANT CRÉÉ:', ['id' => $etudiant->id]);

        return redirect()->route('jeux.administrer')
            ->with('success', 'Étudiant créé avec succès!');

    } catch (\Exception $e) {
        Log::error(' ERREUR STORE:', ['message' => $e->getMessage()]);
        return back()->withInput()
            ->withErrors(['error' => 'Erreur lors de la création: ' . $e->getMessage()]);
    }
}

    /**
     * Display the specified resource.
     */
    public function show()
    {
        $groupes = Groupe::orderBy('nom')->get();
        $etudiants = Etudiant::orderBy('nom')->get();
    return view('update.showEtudiant', compact( 'groupes', 'etudiants'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Etudiant $etudiant)
    {
        $groupes = Groupe::all();
        return view('update.updateEtudiant', compact('etudiant', 'groupes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Etudiant $etudiant)
{
    $request->validate([
        'nom' => 'required|string|max:255',
        'prenom' => 'required|string|max:255',
        'groupe_id' => 'required|exists:groupes,id',
    ]);

    $etudiant->nom = $request->nom;
    $etudiant->prenom = $request->prenom;
    $etudiant->groupe_id = $request->groupe_id;
    $etudiant->save();

    return redirect()->route('jeux.administrer')->with('success', 'Étudiant mis à jour avec succès !');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Etudiant $etudiant)
    {
        // Supprimer les relations dans la table pivot
        $etudiant->jeux()->detach();
        $etudiant->delete();
        return redirect()->route('jeux.administrer')->with('success', 'Étudiant supprimé avec succès !');
    }
}
