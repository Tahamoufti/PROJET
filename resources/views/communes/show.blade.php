@extends('layouts.app')

@push('styles')
<style>
.detail-head{padding:22px;background:linear-gradient(135deg,#171d3a,#11162a);border-radius:18px 18px 0 0;border:1px solid var(--border);border-bottom:none;position:relative;}
.detail-head h2{font-size:20px;font-weight:800;}
.detail-head p{font-size:13px;color:var(--muted);margin-top:5px;}
.detail-body{padding:22px;background:var(--surface);border-radius:0 0 18px 18px;border:1px solid var(--border);}
.stat-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:22px;}
.stat-card{background:var(--surface-2);padding:16px;border-radius:14px;border:1px solid var(--border);}
.stat-card .lbl{font-size:11px;color:var(--muted);font-weight:600;display:block;text-transform:uppercase;letter-spacing:.5px;margin-bottom:6px;}
.stat-card .val{font-size:24px;font-weight:800;}
.back-link{display:inline-flex;align-items:center;gap:8px;color:var(--muted);text-decoration:none;font-size:13px;font-weight:600;margin-bottom:18px;transition:color .2s;}
.back-link:hover{color:var(--ink);}
</style>
@endpush

@section('content')
<a href="{{ route('explorer.index') }}" class="back-link">
    <i class="fa-solid fa-arrow-left"></i> Retour aux communes
</a>

@php
    $score = min(100, (int)(($commune->mosques * 1.5) + ($commune->hospitals * 6) + ($commune->ports * 18)));
    $analysis = "L'indice d'infrastructure calculé est de {$score}%. ";
    $analysis .= ($commune->hospitals < 6)
        ? "⚠️ Déficit médical détecté, priorisation recommandée."
        : "✓ Capacités d'infrastructures optimales.";
@endphp

<div class="detail-head">
    <h2>{{ $commune->name }}</h2>
    <p>{{ $commune->region }}</p>
</div>
<div class="detail-body">
    <div class="stat-grid">
        <div class="stat-card">
            <span class="lbl">🕌 Mosquées</span>
            <div class="val">{{ $commune->mosques }}</div>
        </div>
        <div class="stat-card">
            <span class="lbl">🏥 Hôpitaux</span>
            <div class="val">{{ $commune->hospitals }}</div>
        </div>
        <div class="stat-card">
            <span class="lbl">⚓ Ports</span>
            <div class="val">{{ $commune->ports }}</div>
        </div>
        <div class="stat-card">
            <span class="lbl">📈 Score Infra</span>
            <div class="val">{{ $score }}%</div>
        </div>
    </div>
    <h3 style="font-size:13px;margin-bottom:8px;font-weight:700;">Analyse du territoire</h3>
    <p style="font-size:12.5px;line-height:1.6;color:var(--muted);">{{ $analysis }}</p>

    @php
        $projets = $commune->projets()->latest()->take(5)->get();
    @endphp
    @if($projets->isNotEmpty())
    <h3 style="font-size:13px;margin:18px 0 10px;font-weight:700;">Derniers projets</h3>
    @foreach($projets as $p)
        <div style="background:var(--surface-2);border-radius:12px;padding:12px 16px;margin-bottom:8px;border:1px solid var(--border);border-left:3px solid {{ $p->isValide() ? 'var(--good)' : 'var(--gold)' }};">
            <strong style="font-size:13px;">{{ $p->title }}</strong>
            <span class="badge {{ $p->isValide() ? 'badge-good' : 'badge-warn' }}" style="margin-left:8px;">{{ $p->status }}</span>
        </div>
    @endforeach
    @endif
</div>
@endsection
