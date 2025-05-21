<!-- resources/views/salaries/index.blade.php -->
@extends('layouts.app')

@section('title', 'Gestion des salaires')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Gestion des salaires</h1>
        <a href="{{ route('salaries.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Ajouter un salaire
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-info">
                <div class="card-body text-center">
                    <i class="fas fa-coins fa-3x text-info mb-3"></i>
                    <h5 class="card-title">Salaire moyen</h5>
                    <h2 class="card-text">{{ number_format($averageSalary ?? 0, 2, ',', ' ') }} DH</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-success">
                <div class="card-body text-center">
                    <i class="fas fa-chart-line fa-3x text-success mb-3"></i>
                    <h5 class="card-title">Salaire le plus élevé</h5>
                    <h2 class="card-text">{{ number_format($maxSalary ?? 0, 2, ',', ' ') }} DH</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-warning">
                <div class="card-body text-center">
                    <i class="fas fa-chart-bar fa-3x text-warning mb-3"></i>
                    <h5 class="card-title">Salaire le moins élevé</h5>
                    <h2 class="card-text">{{ number_format($minSalary ?? 0, 2, ',', ' ') }} DH</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-md-8">
                    <form action="{{ route('salaries.index') }}" method="GET" class="d-flex">
                        <div class="input-group me-2">
                            <span class="input-group-text">Employé</span>
                            <input type="text" name="employee" class="form-control" placeholder="Nom de l'employé" value="{{ request('employee') }}">
                        </div>
                        <div class="input-group me-2">
                            <span class="input-group-text">Département</span>
                            <select name="department" class="form-select">
                                <option value="">Tous</option>
                                <option value="1" {{ request('department') == '1' ? 'selected' : '' }}>Main Salaire</option>
                                <option value="2" {{ request('department') == '2' ? 'selected' : '' }}>Max Salaire</option>
                                <option value="3" {{ request('department') == '3' ? 'selected' : '' }}>commercialisation</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-outline-primary">
                            <i class="fas fa-filter"></i> Filtrer
                        </button>
                    </form>
                </div>
                <div class="col-md-4 text-end">
                    <a href="{{ route('salaries.export', request()->all()) }}" class="btn btn-outline-success">
                        <i class="fas fa-file-export"></i> Exporter
                    </a>
                </div>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Employé</th>
                            <th>Département</th>
                            <th>Montant</th>
                            <th>Date d'effet</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($salaries ?? [] as $salary)
                        <tr>
                            <td>{{ $salary->employee->nom }}</td>
                            <td>{{ $salary->employee->department->name }}</td>
                            <td>{{ number_format($salary->amount, 2, ',', ' ') }} DH</td>
                            <td>{{ \Carbon\Carbon::parse($salary->effective_date)->format('d/m/Y') }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('salaries.edit', $salary->id) }}" class="btn btn-sm btn-warning text-white">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $salary->id }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>

                                <!-- Modal de confirmation de suppression -->
                                <div class="modal fade" id="deleteModal{{ $salary->id }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $salary->id }}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header bg-danger text-white">
                                                <h5 class="modal-title" id="deleteModalLabel{{ $salary->id }}">Confirmer la suppression</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                Êtes-vous sûr de vouloir supprimer ce salaire pour <strong>{{ $salary->employee->nom }}</strong> ?
                                                <div class="alert alert-warning mt-2">
                                                    <i class="fas fa-exclamation-triangle"></i> Attention : Cette action pourrait avoir un impact sur l'historique des salaires.
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                                <form action="{{ route('salaries.destroy', $salary->id) }}" method="POST">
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
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Aucun salaire trouvé.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
