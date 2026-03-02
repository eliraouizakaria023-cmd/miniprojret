@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>{{ $enseignant->nom }}</h1>
            <p class="text-muted">Enseignant</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('enseignants.edit', $enseignant) }}" class="btn btn-warning">
                <i class="bi bi-pencil"></i> Éditer
            </a>
            <form action="{{ route('enseignants.destroy', $enseignant) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr ?')">
                    <i class="bi bi-trash"></i> Supprimer
                </button>
            </form>
            <a href="{{ route('enseignants.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Retour
            </a>
        </div>
    </div>

    @if($message = Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Informations Enseignant -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Informations Personnelles</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p>
                        <strong>Email:</strong><br>
                        <a href="mailto:{{ $enseignant->email }}">{{ $enseignant->email }}</a>
                    </p>
                </div>
                <div class="col-md-6">
                    <p>
                        <strong>Spécialité:</strong><br>
                        {{ $enseignant->specialite ?? 'Non renseignée' }}
                    </p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <p>
                        <strong>Date de création:</strong><br>
                        {{ $enseignant->created_at->format('d/m/Y H:i') }}
                    </p>
                </div>
                <div class="col-md-6">
                    <p>
                        <strong>Dernière modification:</strong><br>
                        {{ $enseignant->updated_at->format('d/m/Y H:i') }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Matières et Étudiants -->
    <div class="card">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0">Matières & Étudiants</h5>
        </div>
        <div class="card-body">
            @if(count($matieres) > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Matière</th>
                                <th>Coefficient</th>
                                <th class="text-center">Nombre d'Étudiants</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($matieres as $matiere)
                                <tr>
                                    <td>
                                        <strong>{{ $matiere->nom }}</strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $matiere->coefficient }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-success">{{ $matiere->etudiants->count() }}</span>
                                    </td>
                                    <td>
                                        <a href="#" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#modal-{{ $matiere->id }}">
                                            <i class="bi bi-eye"></i> Voir Étudiants
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Modals pour chaque matière -->
                @foreach($matieres as $matiere)
                    <div class="modal fade" id="modal-{{ $matiere->id }}" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">
                                        Étudiants - {{ $matiere->nom }}
                                        <span class="badge bg-success">{{ $matiere->etudiants->count() }}</span>
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    @if($matiere->etudiants->count() > 0)
                                        <ul class="list-group">
                                            @foreach($matiere->etudiants as $etudiant)
                                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <strong>{{ $etudiant->nom }}</strong>
                                                        <br>
                                                        <small class="text-muted">Email: {{ $etudiant->email }}</small>
                                                    </div>
                                                    <a href="{{ route('etudiants.show', $etudiant) }}" class="btn btn-sm btn-outline-primary">
                                                        Voir Profil
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <div class="alert alert-info">
                                            Aucun étudiant inscrit à cette matière
                                        </div>
                                    @endif
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle"></i>
                    Cet enseignant n'a pas encore de matière assignée.
                    <a href="{{ route('enseignants.edit', $enseignant) }}">Ajouter des matières</a>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Bootstrap CSS & JavaScript (si non inclus dans le layout) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
@endsection
