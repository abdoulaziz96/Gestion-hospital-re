@extends('layouts.app')

@section('title', 'Ajouter une consultation')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Ajouter une consultation</h1>
    <a href="{{ route('consultations.index') }}" class="btn btn-secondary">Retour</a>
</div>

@if($errors->any())
    <div class="alert alert-danger">Veuillez corriger les erreurs dans le formulaire.</div>
@endif

<div class="card">
    <div class="card-body">
        <form action="{{ route('consultations.store') }}" method="POST">
            @include('consultations._form', ['patients' => $patients, 'medecins' => $medecins, 'dossiers' => $dossiers, 'buttonText' => 'Créer'])
        </form>
    </div>
</div>

@endsection
