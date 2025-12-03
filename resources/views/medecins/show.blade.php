@extends('layouts.app')

@section('title', 'Détails du médecin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Détails du médecin</h1>
    <div>
        <a href="{{ route('medecins.edit', $medecin) }}" class="btn btn-warning">Modifier</a>
        <a href="{{ route('medecins.index') }}" class="btn btn-secondary">Retour</a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <dl class="row">
            <dt class="col-sm-3">ID</dt>
            <dd class="col-sm-9">{{ $medecin->id_medecin }}</dd>

            <dt class="col-sm-3">Nom</dt>
            <dd class="col-sm-9">{{ $medecin->nom }} {{ $medecin->prenom }}</dd>

            <dt class="col-sm-3">Spécialité</dt>
            <dd class="col-sm-9">{{ $medecin->specialite ?? '-' }}</dd>

            <dt class="col-sm-3">Téléphone</dt>
            <dd class="col-sm-9">{{ $medecin->telephone ?? '-' }}</dd>

            <dt class="col-sm-3">Email</dt>
            <dd class="col-sm-9">{{ $medecin->email ?? '-' }}</dd>
        </dl>
    </div>
</div>

@endsection
