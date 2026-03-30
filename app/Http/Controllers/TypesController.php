<?php

namespace App\Http\Controllers;
use App\Models\Type;
use App\Http\Requests\TypeRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TypesController extends Controller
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
        //
        return View('creations.createType');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TypeRequest $request)
    {
        //
        try {
            $type = new Type ($request->all());
            $type->save();
        } catch (\Throwable $th) {
            Log::debug($th);
        }

        return redirect()->route('jeux.administrer')->with('success', 'Type créé avec success.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Type $type)
    {
        return view('update.showType', compact('type'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Type $type)
    {
        return view ('update.typeModifier', compact('type'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TypeRequest $request, Type $type)
    {
        //
        $type->nom = $request->nom;
        $type->save();

        return redirect()->route('jeux.administrer')
            ->with('success', 'Type modifié avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $type = Type::findOrFail($id);

        foreach ($type->jeux as $jeu) {
            $jeu->type_id = null;
            $jeu->save();
        }   
        $type->delete();

        return redirect()->route('jeux.administrer')->with('success', 'Le type a été supprimé avec succès');
    }

    public function allerVersSupprimer(){
        $types = Type::all();
        return view('delete.deleteType', compact('types'));
    }
}
