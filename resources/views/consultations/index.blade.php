@extends('layouts.app')

@section('title', 'Liste des Consultations')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Liste des Consultations</h1>

    @if($consultations->isEmpty())
        <p>Aucune consultation trouvée.</p>
    @else
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Patient</th>
                    <th>Médecin</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($consultations as $consultation)
                    <tr>
                        <td>{{ $consultation->id }}</td>
                        <td>{{ $consultation->patient->nom ?? 'N/A' }}</td>
                        <td>{{ $consultation->medecin->nom ?? 'N/A' }}</td>
                        <td>{{ $consultation->created_at->format('d/m/Y') }}</td>
                        <td>
                            <a href="{{ route('consultations.show', $consultation) }}" class="btn btn-info btn-sm">Voir</a>
                            <a href="{{ route('consultations.edit', $consultation) }}" class="btn btn-warning btn-sm">Modifier</a>
                            <form action="{{ route('consultations.destroy', $consultation) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr ?')">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection