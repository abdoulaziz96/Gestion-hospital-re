<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ url('/') }}">
            <i class="bi bi-hospital"></i> Gestion Hôpital
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('patients*') ? 'active' : '' }}" 
                       href="{{ route('patients.index') }}">
                        <i class="bi bi-people"></i> Patients
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('medecins*') ? 'active' : '' }}" 
                       href="{{ route('medecins.index') }}">
                        <i class="bi bi-person-badge"></i> Médecins
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('consultations*') ? 'active' : '' }}" 
                       href="{{ route('consultations.index') }}">
                        <i class="bi bi-clipboard-pulse"></i> Consultations
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('dossiers*') ? 'active' : '' }}" 
                       href="{{ route('dossiers.index') }}">
                        <i class="bi bi-file-medical"></i> Dossiers
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('salles*') ? 'active' : '' }}" 
                       href="{{ route('salles.index') }}">
                        <i class="bi bi-door-closed"></i> Salles
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>