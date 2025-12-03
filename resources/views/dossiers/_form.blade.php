Formulaire partiel pour créer ou modifier un dossier, incluant les champs pour les relations et les détails du dossier.

<div class="mb-3">
    <label for="patient_id" class="form-label">Patient</label>
    <select name="patient_id" id="patient_id" class="form-control" required>
        <option value="">-- Sélectionner un patient --</option>
        @foreach($patients as $patient)
            <option value="{{ $patient->id }}" {{ isset($dossier) && $dossier->patient_id == $patient->id ? 'selected' : '' }}>
                {{ $patient->nom }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label for="medecin_id" class="form-label">Médecin</label>
    <select name="medecin_id" id="medecin_id" class="form-control" required>
        <option value="">-- Sélectionner un médecin --</option>
        @foreach($medecins as $medecin)
            <option value="{{ $medecin->id }}" {{ isset($dossier) && $dossier->medecin_id == $medecin->id ? 'selected' : '' }}>
                {{ $medecin->nom }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label for="consultation" class="form-label">Consultation</label>
    <textarea name="consultation" id="consultation" class="form-control" rows="3">{{ old('consultation', $dossier->consultation ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label for="prescription" class="form-label">Prescription</label>
    <textarea name="prescription" id="prescription" class="form-control" rows="3">{{ old('prescription', $dossier->prescription ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label for="examen" class="form-label">Examen</label>
    <textarea name="examen" id="examen" class="form-control" rows="3">{{ old('examen', $dossier->examen ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label for="traitement" class="form-label">Traitement</label>
    <textarea name="traitement" id="traitement" class="form-control" rows="3">{{ old('traitement', $dossier->traitement ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label for="statut" class="form-label">Statut</label>
    <select name="statut" id="statut" class="form-control">
        <option value="en_cours" {{ isset($dossier) && $dossier->statut == 'en_cours' ? 'selected' : '' }}>En cours</option>
        <option value="termine" {{ isset($dossier) && $dossier->statut == 'termine' ? 'selected' : '' }}>Terminé</option>
    </select>
</div>