@extends('layouts.app')

@push('styles')
<style>
.kpi-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:18px;margin-bottom:22px;}
.kpi-card{background:var(--surface);padding:22px;border-radius:18px;display:flex;align-items:center;justify-content:space-between;border:1px solid var(--border);}
.kpi-card h3{font-size:27px;font-weight:800;letter-spacing:-1px;}
.kpi-card p{font-size:12.5px;color:var(--muted);font-weight:500;margin-top:2px;}
.kpi-icon{width:50px;height:50px;border-radius:14px;display:flex;justify-content:center;align-items:center;font-size:20px;}
.charts-row{display:grid;grid-template-columns:3fr 2fr;gap:18px;min-height:380px;}
.chart-box{background:var(--surface);padding:20px;border-radius:18px;display:flex;flex-direction:column;border:1px solid var(--border);}
.chart-box h3{font-size:14.5px;margin-bottom:16px;font-weight:700;border-bottom:1px solid var(--border);padding-bottom:12px;}
.chart-wrap{flex:1;position:relative;min-height:300px;}
</style>
@endpush

@section('content')
<div class="page-header">
    <div>
        <h1>Indicateurs Clés & Statistiques</h1>
        <p>
            @if(auth()->user()->isExecution())
                Statistiques analytiques de {{ auth()->user()->commune }}
            @else
                Tableau de bord analytique consolidé à l'échelle du Royaume
            @endif
        </p>
    </div>
</div>

<div class="kpi-grid">
    <div class="kpi-card">
        <div><h3>{{ $communes->count() }}</h3><p>Communes</p></div>
        <div class="kpi-icon" style="background:rgba(124,108,255,.15);color:#a59dff;"><i class="fa-solid fa-city"></i></div>
    </div>
    <div class="kpi-card">
        <div><h3>{{ $totalMosques }}</h3><p>Mosquées</p></div>
        <div class="kpi-icon" style="background:rgba(52,211,153,.15);color:var(--good);"><i class="fa-solid fa-mosque"></i></div>
    </div>
    <div class="kpi-card">
        <div><h3>{{ $totalHospitals }}</h3><p>Hôpitaux</p></div>
        <div class="kpi-icon" style="background:rgba(251,113,133,.15);color:var(--bad);"><i class="fa-solid fa-hospital-user"></i></div>
    </div>
    <div class="kpi-card">
        <div><h3>{{ $projets->count() }}</h3><p>Projets</p></div>
        <div class="kpi-icon" style="background:rgba(245,158,11,.15);color:var(--gold);"><i class="fa-solid fa-trowel-bricks"></i></div>
    </div>
</div>

<div class="charts-row">
    <div class="chart-box">
        <h3>Répartition des Équipements par Territoire</h3>
        <div class="chart-wrap"><canvas id="chart-bars"></canvas></div>
    </div>
    <div class="chart-box">
        <h3>Part Globale des Infrastructures</h3>
        <div class="chart-wrap"><canvas id="chart-pie"></canvas></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
Chart.defaults.color = '#8c93b8';
Chart.defaults.borderColor = '#252c4a';

const barLabels    = @json($barLabels);
const barMosques   = @json($barMosques);
const barHospitals = @json($barHospitals);

new Chart(document.getElementById('chart-bars').getContext('2d'), {
    type: 'bar',
    data: {
        labels: barLabels,
        datasets: [
            { label: 'Mosquées',  data: barMosques,   backgroundColor: '#34d399', borderRadius: 6 },
            { label: 'Hôpitaux',  data: barHospitals, backgroundColor: '#fb7185', borderRadius: 6 }
        ]
    },
    options: { responsive: true, maintainAspectRatio: false }
});

new Chart(document.getElementById('chart-pie').getContext('2d'), {
    type: 'doughnut',
    data: {
        labels: ['Mosquées', 'Hôpitaux', 'Ports'],
        datasets: [{
            data: [{{ $totalMosques }}, {{ $totalHospitals }}, {{ $totalPorts }}],
            backgroundColor: ['#34d399', '#fb7185', '#f59e0b'],
            borderColor: '#11162a', borderWidth: 3
        }]
    },
    options: { responsive: true, maintainAspectRatio: false }
});
</script>
@endpush
