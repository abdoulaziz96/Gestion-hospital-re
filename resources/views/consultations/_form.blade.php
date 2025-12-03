@csrf

<div class="mb-3">
    <label for="id_patient" class="form-label">Patient <span class="text-danger">*</span></label>
    <select name="id_patient" id="id_patient" class="form-select" required>
        <option value="">-- Choisir un patient --</option>
        @foreach($patients as $patient)
            <option value="{{ $patient->id_patient }}" {{ (string) old('id_patient', $consultation->id_patient ?? '') === (string) $patient->id_patient ? 'selected' : '' }}>{{ $patient->nom }} {{ $patient->prenom }}</option>
        @endforeach
    </select>
    @error('id_patient')<div class="text-danger small">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="id_medecin" class="form-label">Médecin</label>
    <select name="id_medecin" id="id_medecin" class="form-select">
        <option value="">-- Choisir un médecin --</option>
        @foreach($medecins as $medecin)
            <option value="{{ $medecin->id_medecin }}" {{ (string) old('id_medecin', $consultation->id_medecin ?? '') === (string) $medecin->id_medecin ? 'selected' : '' }}>{{ $medecin->prenom }} {{ $medecin->nom }}</option>
        @endforeach
    </select>
    @error('id_medecin')<div class="text-danger small">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="id_dossier" class="form-label">Dossier (optionnel)</label>
    <select name="id_dossier" id="id_dossier" class="form-select">
        <option value="">-- Aucun --</option>
        @foreach($dossiers as $dossier)
            <option value="{{ $dossier->id_dossier }}" {{ (string) old('id_dossier', $consultation->id_dossier ?? '') === (string) $dossier->id_dossier ? 'selected' : '' }}>Dossier #{{ $dossier->id_dossier }} - {{ $dossier->statut ?? '' }}</option>
        @endforeach
    </select>
    @error('id_dossier')<div class="text-danger small">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="date_consultation" class="form-label">Date</label>
    <input type="datetime-local" name="date_consultation" id="date_consultation" class="form-control" value="{{ old('date_consultation', isset($consultation->date_consultation) ? $consultation->date_consultation->format('Y-m-d\TH:i') : '') }}">
    @error('date_consultation')<div class="text-danger small">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="motif" class="form-label">Motif</label>
    <textarea name="motif" id="motif" class="form-control">{{ old('motif', $consultation->motif ?? '') }}</textarea>
    @error('motif')<div class="text-danger small">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="type" class="form-label">Type</label>
    <select name="type" id="type" class="form-select">
        <option value="">-- Aucun --</option>
        <option value="urgence" {{ old('type', $consultation->type ?? '') === 'urgence' ? 'selected' : '' }}>Urgence</option>
        <option value="programmee" {{ old('type', $consultation->type ?? '') === 'programmee' ? 'selected' : '' }}>Programmée</option>
        <option value="visite" {{ old('type', $consultation->type ?? '') === 'visite' ? 'selected' : '' }}>Visite</option>
    </select>
    @error('type')<div class="text-danger small">{{ $message }}</div>@enderror
</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">{{ $buttonText ?? 'Enregistrer' }}</button>
    <a href="{{ route('consultations.index') }}" class="btn btn-secondary">Annuler</a>
</div>
