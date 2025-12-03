@extends('layouts.app')

@section('title', 'Ajouter un patient')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Ajouter un patient</h1>
    <a href="{{ route('patients.index') }}" class="btn btn-secondary">Retour</a>
</div>

@if($errors->any())
    <div class="alert alert-danger">Veuillez corriger les erreurs dans le formulaire.</div>
@endif

<div class="card">
    <div class="card-body">
        <form action="{{ route('patients.store') }}" method="POST">
            @include('patients._form', ['salles' => $salles, 'buttonText' => 'Créer'])
        </form>
    </div>
</div>

@endsection
