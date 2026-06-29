<?php

namespace App\Http\Controllers;

use App\Models\Commune;
use App\Models\SystemLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class CompteController extends Controller
{
    public function index()
    {
        $users    = User::all();
        $communes = Commune::orderBy('name')->get();
        $logs     = SystemLog::with('user')->latest()->take(30)->get();

        return view('comptes.index', compact('users', 'communes', 'logs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string|unique:users,username|max:50',
            'password' => 'required|string|min:4',
            'role'     => 'required|in:Admin,Modification,Exécution',
            'fullname' => 'required|string|max:100',
            'commune'  => 'nullable|string',
        ], [
            'username.unique'   => 'Cet identifiant est déjà utilisé.',
            'password.min'      => 'Le mot de passe doit contenir au moins 4 caractères.',
        ]);

        $commune = ($request->role === 'Exécution') ? $request->commune : 'National';

        $user = User::create([
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
            'fullname' => $request->fullname,
            'commune'  => $commune,
        ]);

        SystemLog::log("Compte créé : [{$user->username}] - Rôle : {$user->role}");

        return back()->with('success', "Compte créé pour l'agent : {$user->fullname}");
    }

    public function destroy(User $user)
    {
        // Empêcher la suppression du compte admin principal
        if ($user->username === 'admin') {
            return back()->withErrors(['delete' => 'Impossible de supprimer le compte administrateur principal.']);
        }

        $name = $user->fullname;
        $user->delete();
        SystemLog::log("Compte supprimé : {$name}");

        return back()->with('success', "Compte de {$name} supprimé.");
    }
}
