<?php

namespace App\Http\Controllers;

use App\Models\Commune;
use App\Models\Projet;
use App\Models\SystemLog;
use Illuminate\Http\Request;

class ProjetController extends Controller
{
    private function getProjets()
    {
        $user = auth()->user();

        if ($user->isExecution()) {
            return Projet::with('commune')
                ->whereHas('commune', fn($q) => $q->where('name', $user->commune))
                ->latest()->get();
        }

        return Projet::with('commune')->latest()->get();
    }

    public function index(Request $request)
    {
        $projets  = $this->getProjets();
        $communes = $this->getAvailableCommunes();

        // Filtre par statut (onglets)
        if ($request->filled('status') && $request->status !== 'all') {
            $projets = $projets->where('status', $request->status)->values();
        }

        return view('projets.index', compact('projets', 'communes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'commune_id'  => 'required|exists:communes,id',
            'type'        => 'required|in:Mosquée,Hôpital,Port,Autre',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'confirm'     => 'nullable|boolean',
        ]);

        $user   = auth()->user();
        $status = ($request->boolean('confirm') && $user->canModify()) ? 'Validé' : 'En attente';

        $projet = Projet::create([
            'commune_id'  => $request->commune_id,
            'user_id'     => $user->id,
            'type'        => $request->type,
            'title'       => $request->title,
            'description' => $request->description,
            'status'      => $status,
        ]);

        $commune = Commune::find($request->commune_id);
        SystemLog::log("Projet créé : {$projet->title} ({$commune->name}) - Statut: {$status}");

        return back()->with('success', $status === 'Validé'
            ? '✅ Projet enregistré et confirmé.'
            : 'Besoin territorial soumis avec succès.'
        );
    }

    public function approve(Projet $projet)
    {
        $this->authorizeModify();

        $projet->update(['status' => 'Validé']);
        SystemLog::log("Projet approuvé : {$projet->title}");

        return back()->with('success', 'Dossier approuvé avec succès.');
    }

    public function destroy(Projet $projet)
    {
        $this->authorizeModify();

        $title = $projet->title;
        $projet->delete();
        SystemLog::log("Projet supprimé : {$title}");

        return back()->with('success', 'Dossier supprimé.');
    }

    private function authorizeModify()
    {
        if (!auth()->user()->canModify()) {
            abort(403, 'Habilitation insuffisante pour cette action.');
        }
    }

    private function getAvailableCommunes()
    {
        $user = auth()->user();

        return $user->isExecution()
            ? Commune::where('name', $user->commune)->get()
            : Commune::orderBy('name')->get();
    }
}
