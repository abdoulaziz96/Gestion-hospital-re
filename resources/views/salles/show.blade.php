@extends('layouts.app')

@section('title', 'Détails de la salle')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Détails de la salle</h1>
    <div>
        <a href="{{ route('salles.index') }}" class="btn btn-secondary">Retour</a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <dl class="row">
            <dt class="col-sm-3">ID</dt>
            <dd class="col-sm-9">{{ $salle->id_salle }}</dd>

            <dt class="col-sm-3">Type</dt>
            <dd class="col-sm-9">{{ $salle->type }}</dd>

            <dt class="col-sm-3">Numéro</dt>
            <dd class="col-sm-9">{{ $salle->numero ?? '-' }}</dd>

            <dt class="col-sm-3">Capacité</dt>
            <dd class="col-sm-9">{{ $salle->capacite ?? '-' }}</dd>

            <dt class="col-sm-3">Statut</dt>
            <dd class="col-sm-9">{{ $salle->statut ?? '-' }}</dd>
        </dl>
    </div>
</div>

@endsection
