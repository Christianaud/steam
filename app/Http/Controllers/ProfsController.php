<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Prof;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\ProfRequest;

class ProfsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $profs = Prof::all();
        return view('update.showProf', compact('profs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return View('creations.createProf');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProfRequest $request)
    {
        try{
            $prof = new Prof ($request-> all());
            $prof->save();
        } catch(\Throwable $e){
            Log::debug($e);
        }
        return redirect()->route('jeux.administrer')->with('success', 'Prof ajouté avec succès !');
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
    public function edit(string $id)
    {
        $prof = Prof::findOrFail($id);
        return view('update.profModifier', compact('prof'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProfRequest $request, string $id)
    {
        
        $prof = Prof::findOrFail($id);

        try {
            $prof->update($request->validated());
        } catch (\Throwable $e) {
            Log::debug($e);
        }

        return redirect()->route('jeux.administrer')->with('success', 'Prof modifié avec succès !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $prof = Prof::findOrFail($id);
        $prof->delete();

        $prof->notes()->update(['prof_id' => null]);
        return redirect()->route('jeux.administrer')->with('success', 'Prof supprimé avec succès !');
    }

    public function allerVersSupprimer(){
        $profs = Prof::all();
        return view('delete.deleteProf', compact('profs'));
    }
}
