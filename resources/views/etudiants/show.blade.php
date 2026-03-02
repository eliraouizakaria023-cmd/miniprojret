<!DOCTYPE html>
<html>
<head>
    <title>Détails de l'Étudiant</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h1 class="mb-4">Détails de l'Étudiant</h1>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="card">
                <div class="card-body">
                    <p class="card-text"><strong>ID :</strong> {{ $etudiant->id }}</p>
                    <p class="card-text"><strong>Nom :</strong> {{ $etudiant->nom }}</p>
                    <p class="card-text"><strong>Âge :</strong> {{ $etudiant->age }}</p>
                    <p class="card-text"><strong>Email :</strong> {{ $etudiant->email }}</p>
                    <p class="card-text"><strong>Classe :</strong> {{ $etudiant->classe ? $etudiant->classe->nom : '-' }}</p>
                    <p class="card-text"><strong>Créé le :</strong> {{ $etudiant->created_at->format('d/m/Y H:i') }}</p>
                    <p class="card-text"><strong>Modifié le :</strong> {{ $etudiant->updated_at->format('d/m/Y H:i') }}</p>
                    <p class="card-text"><strong>Matières :</strong>
                        @foreach($etudiant->matieres as $matiere)
                            {{ $matiere->nom }}@if(! $loop->last),@endif
                        @endforeach
                    </p>
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <a href="{{ route('etudiants.edit', $etudiant->id) }}" class="btn btn-warning">Modifier</a>
                <a href="{{ route('etudiants.index') }}" class="btn btn-secondary">Retour</a>
                <form action="{{ route('etudiants.destroy', $etudiant->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr ?')">Supprimer</button>
                </form>
            </div>
        </div>
    </div>
</div>
                <a href="{{ route('releve.preview', $etudiant->id) }}" class="btn btn-primary">Voir Relevé</a>
</body>
</html>
