@extends('layouts.app')

@section('title', 'Accueil - Gestion Hospitalière')

@section('content')
<div class="text-center py-5 bg-light rounded">
    <h1 class="display-4 mb-4">Bienvenue au Système de Gestion Hospitalière</h1>
    <p class="lead mb-4">Plateforme complète pour la gestion des patients, consultations et dossiers médicaux</p>
    
    <div class="row mt-5">
        <div class="col-md-4 mb-4">
            <div class="card h-100 border-primary">
                <div class="card-body text-center">
                    <i class="bi bi-people-fill text-primary" style="font-size: 3rem;"></i>
                    <h5 class="card-title mt-3">Gestion des Patients</h5>
                    <p class="card-text">Admission, suivi et historique complet des patients</p>
                    <a href="{{ route('patients.index') }}" class="btn btn-primary">Voir les patients</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card h-100 border-success">
                <div class="card-body text-center">
                    <i class="bi bi-clipboard2-pulse text-success" style="font-size: 3rem;"></i>
                    <h5 class="card-title mt-3">Consultations</h5>
                    <p class="card-text">Suivi des consultations et prescriptions médicales</p>
                    <a href="{{ route('consultations.index') }}" class="btn btn-success">Voir consultations</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card h-100 border-info">
                <div class="card-body text-center">
                    <i class="bi bi-file-earmark-medical text-info" style="font-size: 3rem;"></i>
                    <h5 class="card-title mt-3">Dossiers Médicaux</h5>
                    <p class="card-text">Archivage centralisé des dossiers patients</p>
                    <a href="{{ route('dossiers.index') }}" class="btn btn-info">Voir dossiers</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection