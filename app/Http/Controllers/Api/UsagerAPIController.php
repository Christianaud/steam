<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Usager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UsagerAPIController extends Controller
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
    public function show(string $id)
    {
        //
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

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        $user = Usager::where('email', $request->email)->first();
        
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Identifiants invalides'], 401);
        }
        $tokenResult = $user->createToken('partenaire-x', ['read-jeux', 'read-usagers']);
        $token = $tokenResult->plainTextToken;

        return response()->json(['token' => $token]);
    }

    public function refreshToken(Request $request)
    {
        $user = $request->user();
    
        // Supprimer TOUS les tokens de l'utilisateur
        $user->tokens()->delete();

        $tokenResult = $user->createToken('api-token', ['read-jeux']);
        $token = $tokenResult->plainTextToken;

        return response()->json([
            'token' => $token,
            'message' => 'Token renouvelé avec succès'
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();
        
        return response()->json([
            'message' => 'Déconnexion réussie'
        ]);
    }
}

