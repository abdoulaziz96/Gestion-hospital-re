@extends('layouts.app')

@section('title', 'Ajouter une salle')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Ajouter une salle</h1>
    <a href="{{ route('salles.index') }}" class="btn btn-secondary">Retour</a>
</div>

@if($errors->any())
    <div class="alert alert-danger">Veuillez corriger les erreurs dans le formulaire.</div>
@endif

<div class="card">
    <div class="card-body">
        <form action="{{ route('salles.store') }}" method="POST">
            @include('salles._form', ['buttonText' => 'Créer'])
        </form>
    </div>
</div>

@endsection
