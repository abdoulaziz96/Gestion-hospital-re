@extends('layouts.app')

@section('title', 'Liste des Patients')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Liste des Patients</h1>
    <a href="{{ route('patients.create') }}" class="btn btn-success">+ Ajouter un patient</a>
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
                <th>Téléphone</th>
                <th>Email</th>
                <th>Salle</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($patients as $patient)
            <tr>
                <td>{{ $patient->id_patient }}</td>
                <td>{{ $patient->nom }}</td>
                <td>{{ $patient->prenom }}</td>
                <td>{{ $patient->telephone ?? '-' }}</td>
                <td>{{ $patient->email ?? '-' }}</td>
                <td>{{ $patient->salle ? $patient->salle->type : '-' }}</td>
                <td>
                    <a href="{{ route('patients.show', $patient) }}" class="btn btn-sm btn-info" title="Voir"><i class="bi bi-eye"></i></a>
                    <a href="{{ route('patients.edit', $patient) }}" class="btn btn-sm btn-warning" title="Modifier"><i class="bi bi-pencil"></i></a>
                    <form action="{{ route('patients.destroy', $patient) }}" method="POST" class="d-inline" onsubmit="return confirm('Confirmer la suppression ?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger" title="Supprimer"><i class="bi bi-trash"></i></button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">Aucun patient trouvé.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div>
    {{ $patients->links() }}
</div>
@endsection

