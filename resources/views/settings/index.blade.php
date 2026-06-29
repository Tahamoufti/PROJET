@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1>Configuration</h1>
        <p>Ajustements structurels de l'écosystème</p>
    </div>
</div>

<div class="panel" style="max-width:560px;">
    <h3 style="font-size:15px;margin-bottom:16px;font-weight:700;">Préférences Générales</h3>
    <div class="form-group">
        <label>Seuil d'Alerte d'Infrastructure (%)</label>
        <input type="number" class="form-control" value="40" min="1" max="100">
    </div>
    <div class="form-group">
        <label>Nom de la plateforme</label>
        <input type="text" class="form-control" value="Gestion Territoriale – Maroc">
    </div>
    <button class="btn-primary">Mettre à jour les paramètres</button>
</div>
@endsection
