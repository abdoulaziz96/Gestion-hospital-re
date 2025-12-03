@extends('layouts.app')

@section('title', 'Détails du Dossier')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Détails du Dossier</h1>

    <div class="mb-3">
        <strong>Patient :</strong> {{ $dossier->patient->nom ?? 'N/A' }}
    </div>

    <div class="mb-3">
        <strong>Médecin :</strong> {{ $dossier->medecin->nom ?? 'N/A' }}
    </div>

    <div class="mb-3">
        <strong>Consultation :</strong>
        <p>{{ $dossier->consultation }}</p>
    </div>

    <div class="mb-3">
        <strong>Prescription :</strong>
        <p>{{ $dossier->prescription }}</p>
    </div>

    <div class="mb-3">
        <strong>Examen :</strong>
        <p>{{ $dossier->examen }}</p>
    </div>

    <div class="mb-3">
        <strong>Traitement :</strong>
        <p>{{ $dossier->traitement }}</p>
    </div>

    <div class="mb-3">
        <strong>Statut :</strong> {{ ucfirst($dossier->statut) }}
    </div>

    <a href="{{ route('dossiers.index') }}" class="btn btn-primary">Retour à la liste</a>
</div>
@endsection