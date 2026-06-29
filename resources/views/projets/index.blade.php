@extends('layouts.app')

@push('styles')
<style>
.planner-layout{display:grid;grid-template-columns:1fr 2fr;gap:20px;min-height:calc(100vh - 160px);}
.plan-form{background:var(--surface);border-radius:18px;padding:24px;border:1px solid var(--border);}
.plan-list{background:var(--surface);border-radius:18px;padding:24px;border:1px solid var(--border);display:flex;flex-direction:column;}
.tabs{display:flex;gap:8px;margin-bottom:18px;border-bottom:1px solid var(--border);padding-bottom:10px;}
.tab-btn{background:none;border:none;padding:8px 16px;font-size:13px;font-weight:600;color:var(--muted);cursor:pointer;border-radius:8px;transition:all .2s;text-decoration:none;}
.tab-btn.active,.tab-btn:hover{background:var(--surface-2);color:var(--ink);}
.proj-card{background:var(--surface-2);border-radius:14px;padding:16px;border:1px solid var(--border);border-left:4px solid var(--brand);position:relative;margin-bottom:12px;}
.proj-card.done{border-left-color:var(--good);}
.proj-card h4{font-size:14px;font-weight:700;padding-right:80px;}
.card-actions{position:absolute;top:14px;right:14px;display:flex;gap:6px;}
.icon-btn{background:var(--surface);border:1px solid var(--border);width:30px;height:30px;border-radius:8px;display:inline-flex;justify-content:center;align-items:center;cursor:pointer;font-size:11px;color:var(--muted);transition:all .2s;}
.icon-btn:hover{background:var(--brand);color:white;border-color:var(--brand);}
</style>
@endpush

@section('content')
<div class="page-header">
    <div>
        <h1>Planificateur de Projets & Besoins</h1>
        <p>Formuler et instruire des requêtes d'infrastructure publique</p>
    </div>
</div>

<div class="planner-layout">
    {{-- FORMULAIRE --}}
    <div class="plan-form">
        <h3 style="font-size:14px;margin-bottom:16px;font-weight:700;">Déclarer un Nouveau Besoin</h3>

        <form method="POST" action="{{ route('projets.store') }}">
            @csrf
            <div class="form-group">
                <label>Commune Cible</label>
                <select name="commune_id" class="form-control" required>
                    @foreach($communes as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Type d'Infrastructure</label>
                <select name="type" class="form-control">
                    <option>Mosquée</option>
                    <option>Hôpital</option>
                    <option>Port</option>
                    <option>Autre</option>
                </select>
            </div>
            <div class="form-group">
                <label>Intitulé du Projet</label>
                <input type="text" name="title" class="form-control" placeholder="Ex: Extension dispensaire..." required>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-control" placeholder="Spécifications détaillées du besoin..."></textarea>
            </div>

            <button type="submit" name="confirm" value="0" class="btn-primary w-full">
                Enregistrer le dossier
            </button>

            @if(auth()->user()->canModify())
            <button type="submit" name="confirm" value="1" class="btn-primary btn-success w-full" style="margin-top:10px;">
                <i class="fa-solid fa-check-double"></i> Confirmer / Valider le projet
            </button>
            @endif
        </form>
    </div>

    {{-- LISTE DES PROJETS --}}
    <div class="plan-list">
        <div class="tabs">
            <a href="{{ route('projets.index') }}"
               class="tab-btn {{ !request('status') ? 'active' : '' }}">
                Tous les dossiers
            </a>
            <a href="{{ route('projets.index', ['status' => 'En attente']) }}"
               class="tab-btn {{ request('status') === 'En attente' ? 'active' : '' }}">
                En Attente
            </a>
            <a href="{{ route('projets.index', ['status' => 'Validé']) }}"
               class="tab-btn {{ request('status') === 'Validé' ? 'active' : '' }}">
                Approuvés
            </a>
        </div>

        <div style="flex:1;overflow-y:auto;">
            @forelse($projets as $p)
                <div class="proj-card {{ $p->isValide() ? 'done' : '' }}">
                    <h4>{{ $p->title }}</h4>
                    <p style="font-size:11px;color:var(--muted);margin:5px 0;">
                        <b>Territoire:</b> {{ $p->commune->name }} | <b>Type:</b> {{ $p->type }}
                    </p>
                    <p style="font-size:12px;color:var(--ink);">{{ $p->description }}</p>
                    <span class="badge {{ $p->isValide() ? 'badge-good' : 'badge-warn' }}" style="margin-top:8px;">
                        {{ $p->status }}
                    </span>

                    <div class="card-actions">
                        @if(!$p->isValide() && auth()->user()->canModify())
                            <form method="POST" action="{{ route('projets.approve', $p) }}" style="display:inline;">
                                @csrf @method('PATCH')
                                <button type="submit" class="icon-btn" title="Approuver">
                                    <i class="fa-solid fa-check" style="color:var(--good);"></i>
                                </button>
                            </form>
                        @endif
                        @if(auth()->user()->canModify())
                            <form method="POST" action="{{ route('projets.destroy', $p) }}" style="display:inline;"
                                  onsubmit="return confirm('Supprimer ce dossier ?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="icon-btn" title="Supprimer">
                                    <i class="fa-solid fa-trash" style="color:var(--bad);"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <p style="color:var(--muted);font-size:13px;text-align:center;padding:40px 0;">
                    Aucun projet enregistré.
                </p>
            @endforelse
        </div>
    </div>
</div>
@endsection
