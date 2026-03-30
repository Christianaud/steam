<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mode;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\ModeRequest;

class ModesController extends Controller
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
        return View('jeux.createMode');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ModeRequest $request)
    {
        try{
            $mode= new Mode ($request-> all());
            $mode->save(); 
            
        } catch(\Throwable $e){
            Log::debug($e);
        }
        return redirect()->route('jeux.administrer')->with('success', 'Le mode a été ajouté avec succès !');;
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
        $modes = Mode::all();
        return View('update.modeModifier', compact('modes'));    
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ModeRequest $request, Mode $mode)
    {
        try{
            $mode->nom = $request->nom;
            $mode->save();
            return redirect()->route('jeux.administrer')->with('success', 'Le mode a été modifié avec succès !');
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
        //supprimer
        try{
            $mode = Mode::findOrFail($id);

            $mode->jeux()->detach();

            $mode->delete();

            return redirect()->route('jeux.administrer')->with('success', 'Le mode a été supprimé avec succès.');
        } catch(\Throwable $e) {
            Log::error('Erreur lors de la suppression de mode :', ['id' => $id, 'erreur' => $e->getMessage()]);
            return redirect()->route('jeux.administrer')->with('error', 'Impossible de supprimer le jeu.');
        }
    }

    public function allerVersSupprimer() // va vers le site original du jeu
    {    
        $modes = Mode::all();
        return view('delete.deleteMode', compact('modes'));
    }
}
