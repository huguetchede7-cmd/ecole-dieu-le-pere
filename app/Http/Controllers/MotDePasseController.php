<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Utilisateur;

class MotDePasseController extends Controller
{
    // Afficher le formulaire
    public function afficher()
    {
        return view('admin.mot-de-passe');
    }

    // Changer son propre mot de passe
    public function modifier(Request $request)
    {
        $request->validate([
            'mot_de_passe_actuel'  => 'required',
            'nouveau_mot_de_passe' => 'required|min:8|confirmed|different:mot_de_passe_actuel',
        ], [
            'mot_de_passe_actuel.required'      => 'Saisissez votre mot de passe actuel.',
            'nouveau_mot_de_passe.required'     => 'Saisissez le nouveau mot de passe.',
            'nouveau_mot_de_passe.min'          => 'Le nouveau mot de passe doit contenir au moins 8 caractères.',
            'nouveau_mot_de_passe.confirmed'    => 'La confirmation ne correspond pas au nouveau mot de passe.',
            'nouveau_mot_de_passe.different'    => 'Le nouveau mot de passe doit être différent de l\'actuel.',
        ]);

        $utilisateur = Utilisateur::findOrFail(session('utilisateur_id'));

        if (!Hash::check($request->mot_de_passe_actuel, $utilisateur->mot_de_passe)) {
            return back()->withErrors(['mot_de_passe_actuel' => 'Le mot de passe actuel est incorrect.']);
        }

        $utilisateur->mot_de_passe = Hash::make($request->nouveau_mot_de_passe);
        $utilisateur->save();

        return redirect('/admin/mot-de-passe')->with('success', 'Votre mot de passe a été changé.');
    }
}
