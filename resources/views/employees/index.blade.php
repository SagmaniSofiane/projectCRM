@extends('layouts.app')

@section('title', 'Liste des Employés')

@section('content')
<h1 class="mb-4">Liste des Employee</h1>
<div class="container-fluid">
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0 text-primary fw-bold">
                    <i class="fas fa-users me-2"></i>Liste des Employés
                </h5>
                <a href="{{ route('employees.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i> Ajouter un employé
                </a>
            </div>
        </div>

        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="row mb-4">
                <div class="col-md-6">
                    <form action="{{ route('employees.index') }}" method="GET" class="d-flex">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="Rechercher un employé..." value="{{ request('search') }}">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </form>
                </div>
                <div class="col-md-6">
                    <div class="d-flex justify-content-end">
                        <div class="dropdown me-2">
                            <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="departmentFilterDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-filter me-1"></i>Département
                            </button>
                            <ul class="dropdown-menu shadow" aria-labelledby="departmentFilterDropdown">
                                <li><a class="dropdown-item" href="{{ route('employees.index') }}">Tous les départements</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <!-- Liste des départements - à remplacer par une boucle sur les départements -->
                                <li><a class="dropdown-item" href="{{ route('employees.index', ['department' => 1]) }}">IT</a></li>
                                <li><a class="dropdown-item" href="{{ route('employees.index', ['department' => 2]) }}">RH</a></li>
                                <li><a class="dropdown-item" href="{{ route('employees.index', ['department' => 3]) }}">Marketing</a></li>
                            </ul>
                        </div>
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="sortDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-sort me-1"></i>Trier par
                            </button>
                            <ul class="dropdown-menu shadow" aria-labelledby="sortDropdown">
                                <li><a class="dropdown-item" href="{{ route('employees.index', ['sort' => 'name_asc']) }}">Nom (A-Z)</a></li>
                                <li><a class="dropdown-item" href="{{ route('employees.index', ['sort' => 'name_desc']) }}">Nom (Z-A)</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="{{ route('employees.index', ['sort' => 'date_asc']) }}">Date d'embauche (ancienne)</a></li>
                                <li><a class="dropdown-item" href="{{ route('employees.index', ['sort' => 'date_desc']) }}">Date d'embauche (récente)</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover table-striped">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Département</th>
                            <th>Poste</th>
                            <th>Date d'embauche</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($employees ?? [] as $employee)
                        <tr>
                            <td>{{ $employee->id }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                                        {{ strtoupper(substr($employee->nom, 0, 1)) }}
                                    </div>
                                    <span>{{ $employee->nom }}</span>
                                </div>
                            </td>
                            <td>{{ $employee->email }}</td>
                            <td>
                                @if($employee->department)
                                    {{ $employee->department->name }}
                                @else
                                    <span class="text-muted">Aucun département</span>
                                @endif

                            </td>
                            <td>{{ $employee->position }}</td>

                            <td>{{ \Carbon\Carbon::parse($employee->effective_date)->format('d/m/Y') }}</td>
                            <td>
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="{{ route('employees.show', $employee->id) }}" class="btn btn-sm btn-info text-white" data-bs-toggle="tooltip" title="Voir détails">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('employees.edit', $employee->id) }}" class="btn btn-sm btn-warning text-white" data-bs-toggle="tooltip" title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $employee->id }}" title="Supprimer">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>

                                <!-- Modal de confirmation de suppression -->
                                <div class="modal fade" id="deleteModal{{ $employee->id }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $employee->id }}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header bg-danger text-white">
                                                <h5 class="modal-title" id="deleteModalLabel{{ $employee->id }}">
                                                    <i class="fas fa-exclamation-triangle me-2"></i>Confirmer la suppression
                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Êtes-vous sûr de vouloir supprimer l'employé <strong>{{ $employee->full_name }}</strong> ?</p>
                                                <p class="text-danger mb-0"><small>Cette action est irréversible.</small></p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                    <i class="fas fa-times me-1"></i>Annuler
                                                </button>
                                                <form action="{{ route('employees.destroy', $employee->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger">
                                                        <i class="fas fa-trash me-1"></i>Supprimer
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <div class="d-flex flex-column align-items-center">
                                    <i class="fas fa-users-slash fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">Aucun employé trouvé</h5>
                                    <p class="text-muted">Essayez de modifier vos critères de recherche ou ajoutez un nouvel employé</p>
                                    <a href="{{ route('employees.create') }}" class="btn btn-primary mt-2">
                                        <i class="fas fa-plus me-1"></i> Ajouter un employé
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $employees->links() ?? '' }}
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Activer les tooltips Bootstrap
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        })
    });
</script>
@endpush
@endsection
