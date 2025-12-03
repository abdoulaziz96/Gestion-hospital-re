@extends('layouts.app')

@section('title', 'Liste des Salles')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Liste des Salles</h1>
    <a href="{{ route('salles.create') }}" class="btn btn-success">+ Ajouter une salle</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-primary">
            <tr>
                <th>ID</th>
                <th>Type</th>
                <th>Numéro</th>
                <th>Capacité</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($salles as $salle)
            <tr>
                <td>{{ $salle->id_salle }}</td>
                <td>{{ $salle->type }}</td>
                <td>{{ $salle->numero ?? '-' }}</td>
                <td>{{ $salle->capacite ?? '-' }}</td>
                <td>{{ $salle->statut ?? '-' }}</td>
                <td>
                    <a href="{{ route('salles.edit', $salle) }}" class="btn btn-sm btn-warning" title="Modifier"><i class="bi bi-pencil"></i></a>
                    <form action="{{ route('salles.destroy', $salle) }}" method="POST" class="d-inline" onsubmit="return confirm('Confirmer la suppression ?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger" title="Supprimer"><i class="bi bi-trash"></i></button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">Aucune salle trouvée.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div>
    {{ $salles->links() }}
</div>
@endsection
