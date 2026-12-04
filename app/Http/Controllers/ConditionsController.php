<?php

namespace App\Http\Controllers;

use App\Models\Utilisateur;
use Illuminate\Http\Request;

class ConditionsController extends Controller
{
    // Afficher la page des conditions d'utilisation
public function show()
{
    if (!session('utilisateur_id')) {
        return redirect('/login');
    }

    $dejaAccepte = (bool) session('conditions_acceptees');

    return view('conditions', compact('dejaAccepte'));
}

// Enregistrer l'acceptation
public function accepter(Request $request)
{
    if (!session('utilisateur_id')) {
        return redirect('/login');
    }

    $request->validate([
        'accepte' => 'accepted',
    ], [
        'accepte.accepted' => 'Vous devez cocher la case pour continuer.',
    ]);

    Utilisateur::where('id', session('utilisateur_id'))
        ->update(['conditions_acceptees_le' => now()]);

    session(['conditions_acceptees' => true]);

    return redirect('/admin/dashboard');
}
}
