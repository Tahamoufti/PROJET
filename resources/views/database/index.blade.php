@extends('layouts.app')

@push('styles')
<style>
.table-box{background:var(--surface);padding:24px;border-radius:18px;border:1px solid var(--border);}
table.dataTable{width:100%!important;border-collapse:collapse!important;font-size:13px;color:var(--ink);}
table.dataTable thead th{background:var(--surface-2)!important;color:var(--muted)!important;font-weight:700!important;border-bottom:1px solid var(--border)!important;padding:12px 16px!important;}
table.dataTable tbody td{padding:12px 16px!important;border-bottom:1px solid var(--border)!important;color:var(--ink)!important;}
table.dataTable tbody tr:hover{background:var(--surface-2);}
.dataTables_wrapper .dataTables_length,.dataTables_wrapper .dataTables_filter,.dataTables_wrapper .dataTables_info{color:var(--muted)!important;}
.dataTables_wrapper .dataTables_filter input,.dataTables_wrapper .dataTables_length select{background:var(--surface-2);border:1px solid var(--border);color:var(--ink);border-radius:8px;padding:4px 8px;}
.dataTables_wrapper .dataTables_paginate .paginate_button{color:var(--ink)!important;}
.dataTables_wrapper .dataTables_paginate .paginate_button.current{background:var(--brand)!important;border-color:var(--brand)!important;border-radius:6px;}
</style>
@endpush

@section('content')
<div class="page-header">
    <div>
        <h1>Explorateur de Données Tabulaires</h1>
        <p>Registre structurel complet des entités territoriales</p>
    </div>
</div>

<div class="table-box">
    <table id="dt" class="display nowrap">
        <thead>
            <tr>
                <th>ID</th><th>Commune</th><th>Région</th>
                <th>Mosquées</th><th>Hôpitaux</th><th>Ports</th><th>Score</th>
            </tr>
        </thead>
        <tbody>
            @foreach($communes as $c)
                @php $score = min(100, (int)(($c->mosques*1.5)+($c->hospitals*6)+($c->ports*18))); @endphp
                <tr>
                    <td>{{ $c->id }}</td>
                    <td><strong>{{ $c->name }}</strong></td>
                    <td>{{ $c->region }}</td>
                    <td>{{ $c->mosques }}</td>
                    <td>{{ $c->hospitals }}</td>
                    <td>{{ $c->ports }}</td>
                    <td>
                        <span class="badge {{ $score>=70 ? 'badge-good' : ($score>=40 ? 'badge-warn' : 'badge-bad') }}">
                            {{ $score }}%
                        </span>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('#dt').DataTable({
        pageLength: 10,
        lengthMenu: [5, 10, 15, 29],
        scrollX: true,
        language: { url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/fr-FR.json' }
    });
});
</script>
@endpush
