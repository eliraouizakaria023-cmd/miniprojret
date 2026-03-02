@extends('layouts.app')

@section('content')
<div class="container mt-5">

    <h1 class="mb-4">Liste des Étudiants</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="GET" action="{{ route('etudiants.index') }}" class="mb-3">
        <div class="row g-2">
            <div class="col-md-4">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Rechercher..." value="{{ request('search') }}">
                    <button class="btn btn-outline-secondary" type="submit">Rechercher</button>
                </div>
            </div>
            <div class="col-md-3">
                <select name="classe_id" class="form-select" onchange="this.form.submit()">
                    <option value="">Toutes les classes</option>
                    @foreach($classes as $classe)
                        <option value="{{ $classe->id }}" {{ request('classe_id') == $classe->id ? 'selected' : '' }}>{{ $classe->nom }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </form>

    <a href="{{ route('etudiants.create') }}" class="btn btn-primary mb-3">Ajouter un Étudiant</a>

    <!-- Statistiques -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="card-title mb-0">Statistiques par Classe</h5>
                </div>
                <div class="card-body">
                    @if($classes->isEmpty())
                        <p class="text-muted">Aucune classe</p>
                    @else
                        <ul class="list-unstyled">
                            @foreach($classes as $classe)
                                <li class="mb-2">
                                    <strong>{{ $classe->nom }}</strong> : {{ $classe->etudiants_count }} étudiant(s)
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="card-title mb-0">Statistiques par Matière</h5>
                </div>
                <div class="card-body">
                    @if($matieres->isEmpty())
                        <p class="text-muted">Aucune matière</p>
                    @else
                        <ul class="list-unstyled">
                            @foreach($matieres as $matiere)
                                <li class="mb-2">
                                    <strong>{{ $matiere->nom }}</strong> : {{ $matiere->etudiants_count }} étudiant(s)
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th><a href="{{ route('etudiants.index', array_merge(request()->except('page'), ['sort'=>'nom'])) }}">Nom</a></th>
                <th><a href="{{ route('etudiants.index', array_merge(request()->except('page'), ['sort'=>'age'])) }}">Âge</a></th>
                <th><a href="{{ route('etudiants.index', array_merge(request()->except('page'), ['sort'=>'email'])) }}">Email</a></th>
                <th>Classe</th>
                <th>Matières</th>
                <th>Moyenne</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($etudiants as $etudiant)
                <tr>
                    <td>{{ $etudiant->id }}</td>
                    <td>{{ $etudiant->nom }}</td>
                    <td>{{ $etudiant->age }}</td>
                    <td>{{ $etudiant->email }}</td>
                    <td>{{ $etudiant->classe ? $etudiant->classe->nom : '-' }}</td>
                    <td>
                        @foreach($etudiant->matieres as $matiere)
                            {{ $matiere->nom }} ({{ $matiere->pivot->note }})@if(! $loop->last), @endif
                        @endforeach
                    </td>
                    <td>{{ round($etudiant->moyenne(),2) }}</td>
                    <td>
                        <a href="{{ route('etudiants.show', $etudiant->id) }}" class="btn btn-sm btn-info">Voir</a>
                        <a href="{{ route('etudiants.edit', $etudiant->id) }}" class="btn btn-sm btn-warning">Modifier</a>
                        <form action="{{ route('etudiants.destroy', $etudiant->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr ?')">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Aucun étudiant trouvé</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $etudiants->links() }}

</div>


@endsection
