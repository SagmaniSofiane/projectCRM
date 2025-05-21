<!-- resources/views/departments/show.blade.php -->
@extends('layouts.app')

@section('title', 'Détails du Département')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>{{ $department->name }}</h1>
        <div class="btn-group" role="group">
            <a href="{{ route('departments.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour à la liste
            </a>
            <a href="{{ route('departments.edit', $department->id) }}" class="btn btn-warning text-white">
                <i class="fas fa-edit"></i> Modifier
            </a>
            <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                <i class="fas fa-trash"></i> Supprimer
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <!-- Informations du département -->
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title mb-0">Informations du département</h5>
                </div>
                <div class="card-body">
                    <p><strong>Nom:</strong> {{ $department->name }}</p>
                    <p><strong>Description:</strong> {{ $department->description ?? 'Aucune description disponible' }}</p>
                    <p><strong>Date de création:</strong> {{ $department->created_at->format('d/m/Y') }}</p>
                    <p><strong>Dernière mise à jour:</strong> {{ $department->updated_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>
        </div>



        

    <!-- Liste des employés -->
    <div class="card mt-4">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Employés du département</h5>
            <a href="{{ route('employees.create', ['department_id' => $department->id]) }}" class="btn btn-sm btn-light">
                <i class="fas fa-plus"></i> Ajouter un employé
            </a>
        </div>
        <div class="card-body">
            @if(count($employees) > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Photo</th>
                                <th>Nom</th>
                                <th>Email</th>
                                <th>Position</th>
                                <th>Date d'embauche</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($employees as $employee)
                                <tr>
                                    <td>
                                        <img src="{{ $employee->profile_photo ? asset('storage/' . $employee->profile_photo) : asset('images/default-profile.png') }}"
                                            class="rounded-circle" width="40" height="40" alt="{{ $employee->prenom }} {{ $employee->nom }}">
                                    </td>
                                    <td>{{ $employee->prenom }} {{ $employee->nom }}</td>
                                    <td>{{ $employee->email }}</td>
                                    <td>{{ $employee->position }}</td>
                                    <td>{{ date('d/m/Y', strtotime($employee->date_d_embauche)) }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('employees.show', $employee->id) }}" class="btn btn-sm btn-info text-white">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('employees.edit', $employee->id) }}" class="btn btn-sm btn-warning text-white">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteEmployeeModal{{ $employee->id }}">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>

                                        <!-- Modal de confirmation de suppression d'employé -->
                                        <div class="modal fade" id="deleteEmployeeModal{{ $employee->id }}" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header bg-danger text-white">
                                                        <h5 class="modal-title">Confirmer la suppression</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        Êtes-vous sûr de vouloir supprimer l'employé <strong>{{ $employee->prenom }} {{ $employee->nom }}</strong> ?
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                                        <form action="{{ route('employees.destroy', $employee->id) }}" method="POST">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger">Supprimer</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination pour les employés -->

                </div>
            @else
                <div class="alert alert-info">
                    Aucun employé dans ce département.
                    <a href="{{ route('employees.create', ['department_id' => $department->id]) }}">Ajouter un employé</a>
                </div>
            @endif
        </div>
    </div>

    <!-- Modal de confirmation de suppression du département -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="deleteModalLabel">Confirmer la suppression</h5>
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
@endsection
