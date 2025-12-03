@extends('layouts.app')

@section('title', 'Accueil - Gestion Hospitalière')

@section('content')
<div class="bg-light">
    <!-- Header Section -->
    <header class="py-4 bg-primary text-white text-center">
        <div class="container">
            <h1 class="display-4">Bienvenue au Système de Gestion Hospitalière</h1>
            <p class="lead">Une solution complète pour la gestion des hôpitaux</p>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="py-5 text-center">
        <div class="container">
            <h2 class="mb-4">Simplifiez la gestion de votre hôpital</h2>
            <p class="mb-4">Gérez efficacement les patients, les consultations et les dossiers médicaux avec notre plateforme intuitive.</p>
            <a href="#services" class="btn btn-primary btn-lg">Découvrir les fonctionnalités</a>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-5 bg-light">
        <div class="container">
            <div class="row">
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
    </section>

    <!-- Footer Section -->
    <footer class="py-4 bg-dark text-white text-center">
        <div class="container">
            <p class="mb-0">&copy; 2025 Gestion Hospitalière. Tous droits réservés.</p>
        </div>
    </footer>
</div>
@endsection