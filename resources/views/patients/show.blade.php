@extends('layouts.app')

@section('title', 'Détails du patient')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Détails du patient</h1>
    <div>
        <a href="{{ route('patients.edit', $patient) }}" class="btn btn-warning">Modifier</a>
        <a href="{{ route('patients.index') }}" class="btn btn-secondary">Retour</a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <dl class="row">
            <dt class="col-sm-3">ID</dt>
            <dd class="col-sm-9">{{ $patient->id_patient }}</dd>

            <dt class="col-sm-3">Nom complet</dt>
            <dd class="col-sm-9">{{ $patient->nom }} {{ $patient->prenom }}</dd>

            <dt class="col-sm-3">Téléphone</dt>
            <dd class="col-sm-9">{{ $patient->telephone ?? '-' }}</dd>

            <dt class="col-sm-3">Email</dt>
            <dd class="col-sm-9">{{ $patient->email ?? '-' }}</dd>

            <dt class="col-sm-3">Âge</dt>
            <dd class="col-sm-9">{{ $patient->age ?? '-' }}</dd>

            <dt class="col-sm-3">Salle</dt>
            <dd class="col-sm-9">{{ $patient->salle ? $patient->salle->type . (isset($patient->salle->numero) ? ' (' . $patient->salle->numero . ')' : '') : '-' }}</dd>

            <dt class="col-sm-3">Statut</dt>
            <dd class="col-sm-9">{{ $patient->statut ?? '-' }}</dd>
        </dl>
    </div>
</div>

@endsection
