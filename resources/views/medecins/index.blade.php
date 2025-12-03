@extends('layouts.app')

@section('title', 'Liste des Médecins')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Liste des Médecins</h1>
    <a href="{{ route('medecins.create') }}" class="btn btn-success">+ Ajouter un médecin</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-primary">
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Spécialité</th>
                <th>Téléphone</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($medecins as $medecin)
            <tr>
                <td>{{ $medecin->id_medecin }}</td>
                <td>{{ $medecin->nom }}</td>
                <td>{{ $medecin->prenom }}</td>
                <td>{{ $medecin->specialite ?? '-' }}</td>
                <td>{{ $medecin->telephone ?? '-' }}</td>
                <td>{{ $medecin->email ?? '-' }}</td>
                <td>
                    <a href="{{ route('medecins.show', $medecin) }}" class="btn btn-sm btn-info" title="Voir"><i class="bi bi-eye"></i></a>
                    <a href="{{ route('medecins.edit', $medecin) }}" class="btn btn-sm btn-warning" title="Modifier"><i class="bi bi-pencil"></i></a>
                    <form action="{{ route('medecins.destroy', $medecin) }}" method="POST" class="d-inline" onsubmit="return confirm('Confirmer la suppression ?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger" title="Supprimer"><i class="bi bi-trash"></i></button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">Aucun médecin trouvé.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div>
    {{ $medecins->links() }}
</div>
@endsection
