<!-- resources/views/departments/index.blade.php -->
@extends('layouts.app')

@section('title', 'Liste des Départements')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Liste des Départements</h1>
        <a href="{{ route('departments.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Ajouter un département
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        @forelse($departments ?? [] as $department)
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0">{{ $department->name }}</h5>
                    </div>
                    <div class="card-body">
                        <p class="card-text">{{ $department->description ?? 'Aucune description disponible' }}</p>

                        <div class="d-flex justify-content-between">
                            <span class="badge bg-info">{{ $department->employees_count ?? 0 }} employés</span>
                            <span class="badge bg-success">{{ $department->job_positions_count ?? 0 }} postes ouverts</span>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <div class="btn-group" role="group">
                            <a href="{{ route('departments.show', $department->id) }}" class="btn btn-sm btn-info text-white">
                                <i class="fas fa-eye"></i> Détails
                            </a>
                            <a href="{{ route('departments.edit', $department->id) }}" class="btn btn-sm btn-warning text-white">
                                <i class="fas fa-edit"></i> Modifier
                            </a>
                        </div>

                        <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $department->id }}">
                            <i class="fas fa-trash"></i> Supprimer
                        </button>
                    </div>
                </div>

                <!-- Modal de confirmation de suppression -->
                <div class="modal fade" id="deleteModal{{ $department->id }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $department->id }}" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header bg-danger text-white">
                                <h5 class="modal-title" id="deleteModalLabel{{ $department->id }}">Confirmer la suppression</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                Êtes-vous sûr de vouloir supprimer le département <strong>{{ $department->name }}</strong> ?
                                <div class="alert alert-warning mt-2">
                                    <i class="fas fa-exclamation-triangle"></i> Attention : Cette action supprimera également tous les employés associés à ce département.
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                <form action="{{ route('departments.destroy', $department->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Supprimer</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">
                    Aucun département n'a été créé. <a href="{{ route('departments.create') }}">Créer un département</a>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-4">
        {{ $departments->links() ?? '' }}
    </div>
</div>
@endsection
