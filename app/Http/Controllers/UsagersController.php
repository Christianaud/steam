<?php

namespace App\Http\Controllers;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Requests\UsagerRequest;
use App\Http\Requests\UsagerUpdateRequest;
use Illuminate\Http\Request;
use App\Models\Usager;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class UsagersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $usagers = Usager::all();
        return view('update.showUsager', compact('usagers'));
    }
    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('creations.createUsager');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UsagerRequest $request)
    {
        try {
            $data = $request->validated();

            $data['password'] = bcrypt($data['password']);

            // 3. Upload de l'avatar (si présent)
            if ($request->hasFile('avatar')) {
                $avatar = $request->file('avatar');
                $nomFichier = time() . '_' . $avatar->getClientOriginalName();
                $avatar->move(public_path('uploads/avatars'), $nomFichier);
            $data['avatar'] = 'uploads/avatars/' . $nomFichier;
            }

        // 4. Création de l’usager
        $usager = new Usager($data);
        $usager->save();

        return redirect()->route('jeux.administrer')->with('success', 'Usager ajouté avec succès !');

    } catch (\Throwable $e) {
        Log::debug($e);
        return redirect()->back()->withErrors(['error' => "Erreur lors de l'ajout"]);
    }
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
    public function edit(Usager $usager)
{
    return view('update.usagerModifier', compact('usager'));
}


    /**
     * Update the specified resource in storage.
     */
    public function update(UsagerUpdateRequest $request, Usager $usager)
    {
        // Champs simples
    $usager->login = $request->login;
    $usager->email = $request->email;
    $usager->role = $request->role;

        // Si un nouveau mot de passe est fourni
    if ($request->filled('password')) {
        $usager->password = Hash::make($request->password);
    }

    // Si un avatar a été upload
    if ($request->hasFile('avatar')) {
        $avatar = $request->file('avatar');
        $nomAvatar = time() . '.' . $avatar->getClientOriginalExtension();
        $avatar->move(public_path('uploads/avatars'), $nomAvatar);
        $usager->avatar = $nomAvatar;
    }

    // Enregistrer
    $usager->save();

    return redirect()->route('jeux.administrer')->with('success', 'Usager modifié avec succès !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $usager = Usager::findOrFail($id);

        $usager->delete();

        // Rediriger vers la liste avec message
        return redirect()->route('jeux.administrer')
                     ->with('success', "L'usager a été supprimé avec succès !");
    }

    public function showLoginForm()
    {
        return view('jeux.login'); // ou le nom de ta vue
    }

    public function login(Request $request)
    {
        $reussi = Auth::attempt(['email' => $request->email, 'password' => $request->password]);
        if($reussi){
            return redirect()->route('jeux.index') ->with('message', "Connexion réussie");
        } else{
            return redirect()->route('usagers.showLoginForm')->withErrors(['Informations invalides']); 
        }
    }

     public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login')->with('status', 'Vous êtes déconnecté.');
    }

    public function showRegisterForm()
    {
        return view('jeux.registrer'); // ou le nom de ta vue
    }

    public function register(Request $request)
    {
     try {
            $data = $request->validate([
            'login' => 'required|min:3|max:50|alpha_num',
            'email' => 'required|email',
            'password' => 'required|min:6|confirmed',
            'avatar' => 'nullable|image|max:2048',
        ]);

            $data['password'] = bcrypt($data['password']);

            // 3. Upload de l'avatar (si présent)
            if ($request->hasFile('avatar')) {
                $avatar = $request->file('avatar');
                $nomFichier = time() . '_' . $avatar->getClientOriginalName();
                $avatar->move(public_path('uploads/avatars'), $nomFichier);
            $data['avatar'] = 'uploads/avatars/' . $nomFichier;
            }

        // 4. Création de l’usager
        $usager = new Usager($data);
        $usager->save();

        return redirect()->route('usagers.showLoginForm')->with('success', 'Usager ajouté avec succès !');

    } catch (\Throwable $e) {
        Log::debug($e);
        return redirect()->back()->withErrors(['error' => "Erreur lors de l'ajout"]);
    }
}
}
