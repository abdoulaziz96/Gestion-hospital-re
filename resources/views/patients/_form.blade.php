@csrf

<div class="mb-3">
    <label for="nom" class="form-label">Nom <span class="text-danger">*</span></label>
    <input type="text" name="nom" id="nom" class="form-control" value="{{ old('nom', $patient->nom ?? '') }}" required>
    @error('nom')<div class="text-danger small">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="prenom" class="form-label">Prénom</label>
    <input type="text" name="prenom" id="prenom" class="form-control" value="{{ old('prenom', $patient->prenom ?? '') }}">
    @error('prenom')<div class="text-danger small">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="telephone" class="form-label">Téléphone</label>
    <input type="text" name="telephone" id="telephone" class="form-control" value="{{ old('telephone', $patient->telephone ?? '') }}">
    @error('telephone')<div class="text-danger small">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="email" class="form-label">Email</label>
    <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $patient->email ?? '') }}">
    @error('email')<div class="text-danger small">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="age" class="form-label">Âge</label>
    <input type="number" name="age" id="age" class="form-control" value="{{ old('age', $patient->age ?? '') }}">
    @error('age')<div class="text-danger small">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="id_salle" class="form-label">Salle</label>
    <select name="id_salle" id="id_salle" class="form-select">
        <option value="">-- Aucune --</option>
        @foreach($salles as $salle)
            <option value="{{ $salle->id_salle }}" {{ (string) old('id_salle', $patient->id_salle ?? '') === (string) $salle->id_salle ? 'selected' : '' }}>{{ $salle->type }} @if($salle->numero) ({{ $salle->numero }})@endif</option>
        @endforeach
    </select>
    @error('id_salle')<div class="text-danger small">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="statut" class="form-label">Statut</label>
    <select name="statut" id="statut" class="form-select">
        <option value="">-- Aucun --</option>
        <option value="hospitalise" {{ old('statut', $patient->statut ?? '') === 'hospitalise' ? 'selected' : '' }}>Hospitalisé</option>
        <option value="en_consultation" {{ old('statut', $patient->statut ?? '') === 'en_consultation' ? 'selected' : '' }}>En consultation</option>
        <option value="sorti" {{ old('statut', $patient->statut ?? '') === 'sorti' ? 'selected' : '' }}>Sorti</option>
    </select>
    @error('statut')<div class="text-danger small">{{ $message }}</div>@enderror
</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">{{ $buttonText ?? 'Enregistrer' }}</button>
    <a href="{{ route('patients.index') }}" class="btn btn-secondary">Annuler</a>
</div>
