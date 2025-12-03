@extends('layouts.app')

@section('title', 'Modifier un Dossier')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Modifier le Dossier</h1>

    <form action="{{ route('dossiers.update', $dossier) }}" method="POST">
        @csrf
        @method('PUT')
        @include('dossiers._form')
        <button type="submit" class="btn btn-success">Mettre à jour</button>
    </form>
</div>
@endsection