<?php

namespace App\Http\Controllers;

use App\Models\Commune;
use App\Models\Projet;

class AnalyticsController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isExecution()) {
            $communes = Commune::where('name', $user->commune)->get();
            $projets  = Projet::whereHas('commune', fn($q) => $q->where('name', $user->commune))->get();
        } else {
            $communes = Commune::all();
            $projets  = Projet::all();
        }

        $totalMosques   = $communes->sum('mosques');
        $totalHospitals = $communes->sum('hospitals');
        $totalPorts     = $communes->sum('ports');

        // Données pour le graphique en barres (10 premières)
        $barLabels    = $communes->take(10)->pluck('name');
        $barMosques   = $communes->take(10)->pluck('mosques');
        $barHospitals = $communes->take(10)->pluck('hospitals');

        return view('analytics.index', compact(
            'communes', 'projets',
            'totalMosques', 'totalHospitals', 'totalPorts',
            'barLabels', 'barMosques', 'barHospitals'
        ));
    }
}
