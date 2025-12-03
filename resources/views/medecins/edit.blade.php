@extends('layouts.app')

@section('title', 'Modifier médecin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Modifier médecin</h1>
    <a href="{{ route('medecins.index') }}" class="btn btn-secondary">Retour</a>
</div>

@if($errors->any())
    <div class="alert alert-danger">Veuillez corriger les erreurs dans le formulaire.</div>
@endif

<div class="card">
    <div class="card-body">
        <form action="{{ route('medecins.update', $medecin) }}" method="POST">
            @method('PUT')
            @include('medecins._form', ['medecin' => $medecin, 'buttonText' => 'Mettre à jour'])
        </form>
    </div>
</div>

@endsection
