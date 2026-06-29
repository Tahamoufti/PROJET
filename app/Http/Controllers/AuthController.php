<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\SystemLog;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ], [
            'username.required' => 'Veuillez saisir votre identifiant.',
            'password.required' => 'Veuillez saisir votre mot de passe.',
        ]);

        $credentials = [
            'username' => $request->username,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            SystemLog::log('Connexion réussie : ' . auth()->user()->username);

            return redirect()->intended(route('explorer.index'));
        }

        return back()->withErrors([
            'login' => 'Identifiants incorrects ou introuvables.',
        ])->withInput(['username' => $request->username]);
    }

    public function logout(Request $request)
    {
        SystemLog::log('Déconnexion : ' . auth()->user()->username);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
