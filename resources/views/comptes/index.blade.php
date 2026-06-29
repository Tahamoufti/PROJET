@extends('layouts.app')

@push('styles')
<style>
.admin-layout{display:grid;grid-template-columns:1fr 2fr;gap:20px;min-height:calc(100vh-160px);}
.admin-form-panel,.admin-list-panel{background:var(--surface);border-radius:18px;padding:24px;border:1px solid var(--border);}
.accounts-table{width:100%;border-collapse:collapse;font-size:13px;}
.accounts-table th{background:var(--surface-2);color:var(--muted);padding:12px;text-align:left;font-weight:700;border-bottom:1px solid var(--border);}
.accounts-table td{padding:12px;border-bottom:1px solid var(--border);vertical-align:middle;}
.role-badge{padding:4px 10px;border-radius:20px;font-size:11px;font-weight:700;display:inline-block;}
.role-Admin{background:rgba(245,158,11,.15);color:var(--gold);}
.role-Modification{background:rgba(124,108,255,.15);color:#a59dff;}
.role-Execution{background:rgba(52,211,153,.15);color:var(--good);}
.log-item{padding:10px 14px;border-bottom:1px solid var(--border);font-size:12px;line-height:1.4;color:var(--muted);}
.log-item .time{color:#5b6390;font-size:10px;display:block;font-weight:600;margin-bottom:3px;}
</style>
@endpush

@section('content')
<div class="page-header">
    <div>
        <h1>Gestion Sécurisée des Comptes</h1>
        <p>Interface Administrateur exclusive pour la création et la supervision des accès</p>
    </div>
</div>

<div class="admin-layout">
    {{-- FORMULAIRE CRÉATION --}}
    <div class="admin-form-panel">
        <h3 style="font-size:14px;margin-bottom:16px;">
            <i class="fa-solid fa-user-plus" style="color:var(--gold);"></i> Créer un Compte d'Accès
        </h3>

        <form method="POST" action="{{ route('comptes.store') }}">
            @csrf
            <div class="form-group">
                <label>Nom d'utilisateur (Identifiant)</label>
                <input type="text" name="username" class="form-control"
                       value="{{ old('username') }}" placeholder="Ex: resp_mellal" required>
            </div>
            <div class="form-group">
                <label>Mot de passe</label>
                <input type="password" name="password" class="form-control"
                       placeholder="Min. 4 caractères" required>
            </div>
            <div class="form-group">
                <label>Rôle du profil</label>
                <select name="role" id="acc-role" class="form-control" onchange="toggleCommune()">
                    <option value="Exécution">Exécution (Vue restreinte sur une commune)</option>
                    <option value="Modification">Modification (Vue globale, peut valider)</option>
                    <option value="Admin">Admin (Accès total)</option>
                </select>
            </div>
            <div class="form-group" id="commune-group">
                <label>Commune Assignée</label>
                <select name="commune" class="form-control">
                    @foreach($communes as $c)
                        <option value="{{ $c->name }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Nom complet de l'agent</label>
                <input type="text" name="fullname" class="form-control"
                       value="{{ old('fullname') }}" placeholder="Prénom et Nom" required>
            </div>
            <button type="submit" class="btn-primary w-full">
                <i class="fa-solid fa-user-plus"></i> Créer le compte
            </button>
        </form>

        <hr style="border:0;border-top:1px solid var(--border);margin:22px 0;">

        <h3 style="font-size:13px;margin-bottom:12px;font-weight:700;">
            <i class="fa-solid fa-scroll"></i> Événements Système
        </h3>
        <div style="max-height:200px;overflow-y:auto;border:1px solid var(--border);border-radius:12px;background:var(--surface-2);">
            @forelse($logs as $log)
                <div class="log-item">
                    <span class="time">{{ $log->created_at->format('H:i') }}</span>
                    {{ $log->action }}
                </div>
            @empty
                <div class="log-item">Aucun événement enregistré.</div>
            @endforelse
        </div>
    </div>

    {{-- LISTE DES COMPTES --}}
    <div class="admin-list-panel">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
            <h3 style="font-size:14px;font-weight:700;">Registre des Utilisateurs Enregistrés</h3>
            <span class="badge" style="background:var(--brand);color:white;border:none;">
                {{ $users->count() }} Actifs
            </span>
        </div>
        <div style="overflow-y:auto;border:1px solid var(--border);border-radius:14px;">
            <table class="accounts-table">
                <thead>
                    <tr>
                        <th>Identifiant</th><th>Nom Complet</th>
                        <th>Rôle</th><th>Territoire</th><th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $u)
                        <tr>
                            <td><strong>{{ $u->username }}</strong></td>
                            <td>{{ $u->fullname }}</td>
                            <td>
                                <span class="role-badge role-{{ str_replace('é','e',$u->role) }}">
                                    {{ $u->role }}
                                </span>
                            </td>
                            <td>
                                <i class="fa-solid fa-location-dot" style="color:var(--muted);margin-right:6px;"></i>
                                {{ $u->commune }}
                            </td>
                            <td>
                                @if($u->username !== 'admin')
                                    <form method="POST" action="{{ route('comptes.destroy', $u) }}"
                                          onsubmit="return confirm('Supprimer ce compte ?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-primary btn-danger">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                @else
                                    <span style="color:var(--muted);font-size:11px;">Protégé</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function toggleCommune() {
    const role = document.getElementById('acc-role').value;
    const grp  = document.getElementById('commune-group');
    grp.style.display = (role === 'Exécution') ? 'block' : 'none';
}
toggleCommune(); // init
</script>
@endpush
