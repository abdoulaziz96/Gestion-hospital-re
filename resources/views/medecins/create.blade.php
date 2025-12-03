@extends('layouts.app')

@section('title', 'Ajouter un médecin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Ajouter un médecin</h1>
    <a href="{{ route('medecins.index') }}" class="btn btn-secondary">Retour</a>
</div>

@if($errors->any())
    <div class="alert alert-danger">Veuillez corriger les erreurs dans le formulaire.</div>
@endif

<div class="card">
    <div class="card-body">
        <form action="{{ route('medecins.store') }}" method="POST">
            @include('medecins._form', ['buttonText' => 'Créer'])
        </form>
    </div>
</div>

@endsection
