@extends('layouts.app')

@section('title', 'Modifier Consultation')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Modifier Consultation</h1>
    <a href="{{ route('consultations.index') }}" class="btn btn-secondary">Retour</a>
</div>

@if($errors->any())
    <div class="alert alert-danger">Veuillez corriger les erreurs dans le formulaire.</div>
@endif

<div class="card">
    <div class="card-body">
        <form action="{{ route('consultations.update', $consultation) }}" method="POST">
            @method('PUT')
            @include('consultations._form', ['consultation' => $consultation, 'patients' => $patients, 'medecins' => $medecins, 'dossiers' => $dossiers, 'buttonText' => 'Mettre à jour'])
        </form>
    </div>
</div>

@endsection
