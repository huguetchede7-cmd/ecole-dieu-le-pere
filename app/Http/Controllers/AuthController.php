<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Utilisateur;

class AuthController extends Controller
{
    // Afficher le formulaire de connexion
    public function showLogin()
    {
        return view('auth.login');
    }

    // Traiter la connexion
    public function login(Request $request)
    {
        $request->validate([
            'email'       => 'required|email',
            'mot_de_passe' => 'required'
        ]);

                // Les cookies techniques doivent avoir été acceptés (champ envoyé par la page de connexion)
        if (!$request->input('cookies_ok')) {
            return back()
                ->withErrors(['email' => 'Vous devez accepter les cookies techniques pour vous connecter.'])
                ->withInput($request->only('email'));
        }

        $utilisateur = Utilisateur::where('email', $request->email)
                                  ->where('statut', 'actif')
                                  ->first();

        if (!$utilisateur || !Hash::check($request->mot_de_passe, $utilisateur->mot_de_passe)) {
            return back()->withErrors([
                'email' => 'Email ou mot de passe incorrect.'
            ]);
        }

        session()->regenerate();

        session([
            'utilisateur_id'   => $utilisateur->id,
            'utilisateur_nom'  => $utilisateur->nom,
            'utilisateur_role' => $utilisateur->role,
            'conditions_acceptees' => $utilisateur->conditions_acceptees_le !== null        ]);

        // Redirection selon le rôle : chacun arrive sur sa première page
        return redirect('/admin/dashboard');
    }

    // Déconnexion
    public function logout()
    {
        session()->flush();
        return redirect('/login');
    }
}