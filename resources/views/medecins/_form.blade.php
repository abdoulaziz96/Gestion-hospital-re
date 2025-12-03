@csrf

<div class="mb-3">
    <label for="nom" class="form-label">Nom <span class="text-danger">*</span></label>
    <input type="text" name="nom" id="nom" class="form-control" value="{{ old('nom', $medecin->nom ?? '') }}" required>
    @error('nom')<div class="text-danger small">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="prenom" class="form-label">Prénom</label>
    <input type="text" name="prenom" id="prenom" class="form-control" value="{{ old('prenom', $medecin->prenom ?? '') }}">
    @error('prenom')<div class="text-danger small">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="specialite" class="form-label">Spécialité</label>
    <input type="text" name="specialite" id="specialite" class="form-control" value="{{ old('specialite', $medecin->specialite ?? '') }}">
    @error('specialite')<div class="text-danger small">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="telephone" class="form-label">Téléphone</label>
    <input type="text" name="telephone" id="telephone" class="form-control" value="{{ old('telephone', $medecin->telephone ?? '') }}">
    @error('telephone')<div class="text-danger small">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="email" class="form-label">Email</label>
    <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $medecin->email ?? '') }}">
    @error('email')<div class="text-danger small">{{ $message }}</div>@enderror
</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">{{ $buttonText ?? 'Enregistrer' }}</button>
    <a href="{{ route('medecins.index') }}" class="btn btn-secondary">Annuler</a>
</div>
