@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title mb-0">Relevé de Notes</h2>
                </div>
                <div class="card-body">

                    <!-- Informations de l'étudiant -->
                    <div class="mb-4">
                        <h5>Informations de l'Étudiant</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Nom :</strong> {{ $etudiant->nom }}</p>
                                <p><strong>Âge :</strong> {{ $etudiant->age }} ans</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Email :</strong> {{ $etudiant->email }}</p>
                                <p><strong>Classe :</strong> {{ $etudiant->classe ? $etudiant->classe->nom : 'Non assignée' }}</p>
                            </div>
                        </div>
                        <hr>
                    </div>

                    <!-- Tableau des matières et notes -->
                    <div class="mb-4">
                        <h5>Matières et Notes</h5>
                        @if($etudiant->matieres->isEmpty())
                            <div class="alert alert-info">
                                Aucune matière assignée à cet étudiant.
                            </div>
                        @else
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Matière</th>
                                        <th>Note</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($etudiant->matieres as $matiere)
                                        <tr>
                                            <td>{{ $matiere->nom }}</td>
                                            <td>
                                                <span class="badge bg-primary">{{ $matiere->pivot->note }}/20</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endif
                        <hr>
                    </div>

                    <!-- Résumé et mention -->
                    <div class="mb-4">
                        <h5>Résumé</h5>
                        <div class="alert alert-light border">
                            <p class="mb-2"><strong>Moyenne générale :</strong> <span class="text-primary" style="font-size: 18px;">{{ number_format($moyenne, 2, ',', ' ') }}/20</span></p>
                            <p class="mb-0"><strong>Mention :</strong>
                                @if($mention === 'Très Bien')
                                    <span class="badge bg-success">{{ $mention }}</span>
                                @elseif($mention === 'Bien')
                                    <span class="badge bg-info">{{ $mention }}</span>
                                @elseif($mention === 'Assez Bien')
                                    <span class="badge bg-warning">{{ $mention }}</span>
                                @elseif($mention === 'Passable')
                                    <span class="badge bg-secondary">{{ $mention }}</span>
                                @else
                                    <span class="badge bg-danger">{{ $mention }}</span>
                                @endif
                            </p>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="d-flex gap-2">
                        <a href="{{ route('releve.pdf', $etudiant->id) }}" class="btn btn-primary">
                            <i class="fas fa-download"></i> Télécharger PDF
                        </a>
                        <a href="{{ route('etudiants.show', $etudiant->id) }}" class="btn btn-secondary">Retour</a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
