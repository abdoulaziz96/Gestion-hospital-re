@csrf

<div class="mb-3">
    <label for="type" class="form-label">Type <span class="text-danger">*</span></label>
    <input type="text" name="type" id="type" class="form-control" value="{{ old('type', $salle->type ?? '') }}" required>
    @error('type')<div class="text-danger small">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="numero" class="form-label">Numéro</label>
    <input type="text" name="numero" id="numero" class="form-control" value="{{ old('numero', $salle->numero ?? '') }}">
    @error('numero')<div class="text-danger small">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="capacite" class="form-label">Capacité</label>
    <input type="number" name="capacite" id="capacite" class="form-control" value="{{ old('capacite', $salle->capacite ?? '') }}">
    @error('capacite')<div class="text-danger small">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="statut" class="form-label">Statut</label>
    <select name="statut" id="statut" class="form-select">
        <option value="">-- Aucun --</option>
        <option value="disponible" {{ old('statut', $salle->statut ?? '') === 'disponible' ? 'selected' : '' }}>Disponible</option>
        <option value="occupée" {{ old('statut', $salle->statut ?? '') === 'occupée' ? 'selected' : '' }}>Occupée</option>
        <option value="maintenance" {{ old('statut', $salle->statut ?? '') === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
    </select>
    @error('statut')<div class="text-danger small">{{ $message }}</div>@enderror
</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">{{ $buttonText ?? 'Enregistrer' }}</button>
    <a href="{{ route('salles.index') }}" class="btn btn-secondary">Annuler</a>
</div>
