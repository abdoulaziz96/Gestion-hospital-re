@extends('layouts.app')

@section('title', 'Modifier Salle')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Modifier Salle</h1>
    <a href="{{ route('salles.index') }}" class="btn btn-secondary">Retour</a>
</div>

@if($errors->any())
    <div class="alert alert-danger">Veuillez corriger les erreurs dans le formulaire.</div>
@endif

<div class="card">
    <div class="card-body">
        <form action="{{ route('salles.update', $salle) }}" method="POST">
            @method('PUT')
            @include('salles._form', ['salle' => $salle, 'buttonText' => 'Mettre à jour'])
        </form>
    </div>
</div>

@endsection
