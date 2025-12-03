@extends('layouts.app')

@section('title', 'Créer un Dossier')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Créer un Nouveau Dossier</h1>

    <form action="{{ route('dossiers.store') }}" method="POST">
        @csrf
        @include('dossiers._form')
        <button type="submit" class="btn btn-success">Enregistrer</button>
    </form>
</div>
@endsection