<!DOCTYPE html>
<html>
<head>
    <title>Ajouter un Étudiant</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h1 class="mb-4">Ajouter un Étudiant</h1>

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('etudiants.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="nom" class="form-label">Nom :</label>
                    <input type="text" id="nom" name="nom" class="form-control" value="{{ old('nom') }}" required>
                    @error('nom')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="age" class="form-label">Âge :</label>
                    <input type="number" id="age" name="age" class="form-control" value="{{ old('age') }}" required>
                    @error('age')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email :</label>
                    <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required>
                    @error('email')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="classe_id" class="form-label">Classe :</label>
                    <select name="classe_id" id="classe_id" class="form-select">
                        <option value="">-- Aucune --</option>
                        @foreach($classes as $classe)
                            <option value="{{ $classe->id }}" {{ old('classe_id') == $classe->id ? 'selected' : '' }}>{{ $classe->nom }}</option>
                        @endforeach
                    </select>
                    @error('classe_id')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <fieldset class="mb-3">
                    <legend>Matières et notes</legend>
                    @foreach($matieres as $matiere)
                        <div class="row align-items-center mb-1">
                            <div class="col-auto">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="matiere_ids[]" value="{{ $matiere->id }}" id="matiere-{{ $matiere->id }}" {{ in_array($matiere->id, old('matiere_ids', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="matiere-{{ $matiere->id }}">{{ $matiere->nom }}</label>
                                </div>
                            </div>
                            <div class="col-auto">
                                <input type="number" step="0.5" min="0" max="20" name="notes[{{ $matiere->id }}]" class="form-control" style="width:6rem;" placeholder="Note" value="{{ old('notes.'.$matiere->id) }}">
                            </div>
                        </div>
                    @endforeach
                    @error('matiere_ids')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                    @error('notes.*')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </fieldset>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Ajouter</button>
                    <a href="{{ route('etudiants.index') }}" class="btn btn-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
