@extends('layouts.app')

@push('styles')
<style>
.explorer-layout{display:flex;gap:20px;min-height:calc(100vh - 140px);}
.search-wrap{position:relative;margin-bottom:16px;}
.search-wrap i{position:absolute;left:16px;top:50%;transform:translateY(-50%);color:var(--muted);}
.search-wrap input{width:100%;padding:13px 16px 13px 42px;border:1.5px solid var(--border);border-radius:12px;outline:none;font-size:13px;background:var(--surface);color:var(--ink);}
.search-wrap input:focus{border-color:var(--brand);}
.commune-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:14px;overflow-y:auto;align-content:start;}
.commune-card{background:var(--surface);border:1px solid var(--border);border-radius:16px;padding:18px;cursor:pointer;transition:all .2s;position:relative;overflow:hidden;text-decoration:none;display:block;color:var(--ink);}
.commune-card::before{content:"";position:absolute;top:0;left:0;width:4px;height:100%;background:linear-gradient(180deg,var(--brand),var(--brand-2));opacity:0;transition:opacity .2s;}
.commune-card:hover{border-color:var(--brand);transform:translateY(-3px);box-shadow:0 14px 30px -12px rgba(124,108,255,.35);}
.commune-card:hover::before{opacity:1;}
.commune-card h4{font-size:15px;font-weight:800;margin-bottom:3px;}
.commune-card .region{font-size:11.5px;color:var(--muted);margin-bottom:14px;}
.commune-card .mini-stats{display:flex;gap:12px;font-size:12px;color:var(--muted);}
.score-pill{position:absolute;top:14px;right:14px;font-size:11px;font-weight:800;padding:4px 9px;border-radius:20px;}
</style>
@endpush

@section('content')
<div class="page-header">
    <div>
        @if(auth()->user()->isExecution())
            <h1>Gestion Territoriale — {{ auth()->user()->commune }}</h1>
            <p>Périmètre d'affectation officiel</p>
        @else
            <h1>Explorateur des Communes</h1>
            <p>Aperçu structurel et infrastructurel multicritère</p>
        @endif
    </div>
</div>

@if(!auth()->user()->isExecution())
<form method="GET" action="{{ route('explorer.index') }}">
    <div class="search-wrap">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Rechercher une commune...">
    </div>
</form>
@endif

<div class="commune-grid">
    @forelse($communes as $commune)
        @php
            $score = min(100, (int)(($commune->mosques * 1.5) + ($commune->hospitals * 6) + ($commune->ports * 18)));
            if ($score >= 70) { $bg = 'rgba(52,211,153,.15)'; $fg = 'var(--good)'; }
            elseif ($score >= 40) { $bg = 'rgba(245,158,11,.15)'; $fg = 'var(--gold)'; }
            else { $bg = 'rgba(251,113,133,.15)'; $fg = 'var(--bad)'; }
        @endphp
        <a href="{{ route('communes.show', $commune) }}" class="commune-card">
            <span class="score-pill" style="background:{{ $bg }};color:{{ $fg }};">{{ $score }}%</span>
            <h4>{{ $commune->name }}</h4>
            <p class="region">{{ $commune->region }}</p>
            <div class="mini-stats">
                <span>🕌 {{ $commune->mosques }}</span>
                <span>🏥 {{ $commune->hospitals }}</span>
                <span>⚓ {{ $commune->ports }}</span>
            </div>
        </a>
    @empty
        <p style="color:var(--muted);font-size:13px;grid-column:1/-1;">Aucune commune trouvée.</p>
    @endforelse
</div>
@endsection
