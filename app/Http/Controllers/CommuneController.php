<?php

namespace App\Http\Controllers;

use App\Models\Commune;
use Illuminate\Http\Request;

class CommuneController extends Controller
{
    /**
     * Filtre les communes selon le rôle :
     * - Exécution => seulement sa commune assignée
     * - Admin / Modification => toutes
     */
    private function getCommunes()
    {
        $user = auth()->user();

        if ($user->isExecution()) {
            return Commune::where('name', $user->commune)->get();
        }

        return Commune::all();
    }

    public function index(Request $request)
    {
        $query = $this->getCommunes();

        // Recherche par nom
        if ($request->filled('q')) {
            $q = $request->q;
            $query = $query->filter(fn($c) => stripos($c->name, $q) !== false
                || stripos($c->region, $q) !== false
            )->values();
        }

        $user = auth()->user();

        // Vue détail directe pour rôle Exécution
        if ($user->isExecution() && $query->count() === 1) {
            return view('communes.index', [
                'communes'       => $query,
                'selectedCommune'=> $query->first(),
                'singleMode'     => true,
            ]);
        }

        return view('communes.index', [
            'communes'    => $query,
            'singleMode'  => false,
        ]);
    }

    public function show(Commune $commune)
    {
        $user = auth()->user();

        // Sécurité : un rôle Exécution ne peut voir que sa commune
        if ($user->isExecution() && $commune->name !== $user->commune) {
            abort(403);
        }

        return view('communes.show', compact('commune'));
    }
}
