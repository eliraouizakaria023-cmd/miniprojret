@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>Enseignants</h1>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('enseignants.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Ajouter un Enseignant
            </a>
        </div>
    </div>

    @if($message = Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(count($enseignants) > 0)
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Spécialité</th>
                        <th>Matières</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($enseignants as $enseignant)
                        <tr>
                            <td>{{ $enseignant->nom }}</td>
                            <td>{{ $enseignant->email }}</td>
                            <td>{{ $enseignant->specialite ?? 'N/A' }}</td>
                            <td>
                                @if($enseignant->matieres->count() > 0)
                                    <span class="badge bg-info">{{ $enseignant->matieres->count() }}</span>
                                @else
                                    <span class="text-muted">Aucune</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('enseignants.show', $enseignant) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i> Voir
                                </a>
                                <a href="{{ route('enseignants.edit', $enseignant) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i> Éditer
                                </a>
                                <form action="{{ route('enseignants.destroy', $enseignant) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr ?')">
                                        <i class="bi bi-trash"></i> Supprimer
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="alert alert-info">
            Aucun enseignant trouvé. <a href="{{ route('enseignants.create') }}">Ajouter un enseignant</a>
        </div>
    @endif
</div>
@endsection
