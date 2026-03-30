<?php

namespace App\Http\Controllers;
use App\Models\Commentaire;
use App\Models\Usager;
use App\Models\Jeu;
use Illuminate\Http\Request;
use App\Http\Requests\CommentaireRequest;
use Illuminate\Support\Facades\Log;

class CommentairesController extends Controller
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
    public function create(Jeu $jeu)
    {
        $usager = auth()->user(); // récupère l'utilisateur connecté
        return View('creations.createCommentaire', compact('jeu', 'usager'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CommentaireRequest $request)
    {
        try{
            $commentaire= new Commentaire($request-> all());
            $commentaire->save(); 
            
        } catch(\Throwable $e){
            Log::debug($e);
        }
        return redirect()->route('jeux.show', $commentaire->jeu_id)->with('success', 'Commentaire ajouté avec succès !');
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
    public function edit(Commentaire $commentaire)
    {
        return view('update.commentaireModifier', compact('commentaire'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CommentaireRequest $request, Commentaire $commentaire)
    {
        try{
            $commentaire->contenu = $request->contenu;
            $commentaire->satisfactionEtoile = $request->satisfactionEtoile;
            $commentaire->save();

            return redirect()->route('jeux.show',  $commentaire->jeu_id)->with('success', 'Le commentaire a été modifié avec succès !');
        } catch (\Throwable $e){
            Log::debug($e);
            return redirect()->route('jeux.show',  $commentaire->jeu_id)->withErrors(['La modification n\'a pas fonctionné']);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try{
            $commentaire = Commentaire::findOrFail($id);

            $commentaire->delete();

            return redirect()->route('jeux.show', $commentaire->jeu_id)->with('success', 'Le commentaire a été supprimé.');
        } catch(\Throwable $e) {
            Log::error('Erreur lors de la suppression de commentaire :', ['id' => $id, 'erreur' => $e->getMessage()]);
            return redirect()->route('jeux.index')->with('error', 'Impossible de supprimer le jeu.');
        }
    }
}
