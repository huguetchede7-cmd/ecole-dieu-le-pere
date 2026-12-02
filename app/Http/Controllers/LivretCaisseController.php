<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Paiement;

class LivretCaisseController extends Controller
{
    public function index(Request $request)
    {
        $periode = $request->get('periode', 'jour');
        $date = Carbon::parse($request->get('date', today()));

        // Début et fin selon la période choisie
        if ($periode === 'mois') {
            $debut = $date->copy()->startOfMonth();
            $fin   = $date->copy()->endOfMonth();
        } elseif ($periode === 'annee') {
            $debut = $date->copy()->startOfYear();
            $fin   = $date->copy()->endOfYear();
        } else {
            $debut = $date->copy()->startOfDay();
            $fin   = $date->copy()->endOfDay();
        }

        $paiements = Paiement::with(['eleve', 'typeFrais', 'comptable', 'recu'])
            ->whereBetween('date_paiement', [$debut->toDateString(), $fin->toDateString()])
            ->orderBy('date_paiement', 'desc')
            ->get();

        $totalEncaisse = $paiements->sum('montant_paye');
        $nbRecus       = $paiements->count();
        $nbEleves      = $paiements->pluck('eleve_id')->unique()->count();

        return view('admin.livret-caisse.index', compact(
            'paiements', 'totalEncaisse', 'nbRecus', 'nbEleves', 'periode', 'date', 'debut', 'fin'
        ));
    }
}