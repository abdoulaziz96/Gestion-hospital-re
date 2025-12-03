@extends('layouts.app')

@section('title', 'Liste des Dossiers')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Liste des Dossiers</h1>

    <a href="{{ route('dossiers.create') }}" class="btn btn-primary mb-3">Ajouter un Dossier</a>

    @if($dossiers->isEmpty())
        <p>Aucun dossier trouvé.</p>
    @else
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Patient</th>
                    <th>Médecin</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($dossiers as $dossier)
                    <tr>
                        <td>{{ $dossier->id }}</td>
                        <td>{{ $dossier->patient->nom ?? 'N/A' }}</td>
                        <td>{{ $dossier->medecin->nom ?? 'N/A' }}</td>
                        <td>{{ ucfirst($dossier->statut) }}</td>
                        <td>
                            <a href="{{ route('dossiers.show', $dossier) }}" class="btn btn-info btn-sm">Voir</a>
                            <a href="{{ route('dossiers.edit', $dossier) }}" class="btn btn-warning btn-sm">Modifier</a>
                            <form action="{{ route('dossiers.destroy', $dossier) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr ?')">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $dossiers->links() }}
    @endif
</div>
@endsection