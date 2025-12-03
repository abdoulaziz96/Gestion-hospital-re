@extends('layouts.app')

@section('title', 'Modifier le patient')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Modifier le patient</h1>
    <a href="{{ route('patients.index') }}" class="btn btn-secondary">Retour</a>
</div>

@if($errors->any())
    <div class="alert alert-danger">Veuillez corriger les erreurs dans le formulaire.</div>
@endif

<div class="card">
    <div class="card-body">
        <form action="{{ route('patients.update', $patient) }}" method="POST">
            @method('PUT')
            @include('patients._form', ['salles' => $salles, 'buttonText' => 'Mettre à jour'])
        </form>
    </div>
</div>

@endsection
