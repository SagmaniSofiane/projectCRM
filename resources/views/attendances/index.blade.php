<!-- resources/views/attendances/index.blade.php -->
@extends('layouts.app')

@section('title', 'Gestion des présences')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Gestion des présences</h1>
        <a href="{{ route('attendances.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Enregistrer des présences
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
            <div class="card border-success">
                <div class="card-body text-center">
                    <i class="fas fa-user-check fa-3x text-success mb-3"></i>
                    <h5 class="card-title">Présents aujourd'hui</h5>
                    <h2 class="card-text">{{ $presentToday  }}</h2>



                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-danger">
                <div class="card-body text-center">
                    <i class="fas fa-user-times fa-3x text-danger mb-3"></i>
                    <h5 class="card-title">Absents aujourd'hui</h5>
                    <h2 class="card-text">{{ $absentToday  }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-warning">
                <div class="card-body text-center">
                    <i class="fas fa-clock fa-3x text-warning mb-3"></i>
                    <h5 class="card-title">En retard aujourd'hui</h5>
                    <h2 class="card-text">{{ $lateToday  }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-md-8">
                    <form action="{{ route('attendances.index') }}" method="GET" class="d-flex">
                        <div class="input-group me-2">
                            <span class="input-group-text">Date</span>
                            <input type="number" name="employee_id" class="form-control" placeholder="N° Employé" value="{{ request('employee_id') }}">

                        </div>
                        <div class="input-group me-2">
                            <span class="input-group-text">Département</span>
                            <select name="department" class="form-select">
                                <option value="">Tous</option>
                                <!-- Liste des départements - à remplacer par une boucle -->
                                <option value="1" {{ request('department') == '1' ? 'selected' : '' }}>IT</option>
                                <option value="2" {{ request('department') == '2' ? 'selected' : '' }}>RH</option>
                                <option value="3" {{ request('department') == '3' ? 'selected' : '' }}>Marketing</option>
                            </select>
                        </div>
                        <div class="input-group me-2">
                            <span class="input-group-text">Statut</span>
                            <select name="status" class="form-select">
                                <option value="">Tous</option>
                                <option value="present" {{ request('status') == 'present' ? 'selected' : '' }}>Présent</option>
                                <option value="absent" {{ request('status') == 'absent' ? 'selected' : '' }}>Absent</option>
                                <option value="late" {{ request('status') == 'late' ? 'selected' : '' }}>En retard</option>
                                <option value="half_day" {{ request('status') == 'half_day' ? 'selected' : '' }}>Demi-journée</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-outline-primary">
                            <i class="fas fa-filter"></i> Filtrer
                        </button>
                    </form>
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
                            <th>Date</th>
                            <th>Statut</th>
                            <th>Note</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($attendances ?? [] as $attendance)
                        <tr class="{{ $attendance->status == 'present' ? 'table-success' : ($attendance->status == 'absent' ? 'table-danger' : ($attendance->status == 'late' ? 'table-warning' : 'table-light')) }}">
                            <td>{{ $attendance->employee->nom }}</td>
                            <td>{{ $attendance->employee->department->name }}</td>
                            <td>{{ \Carbon\Carbon::parse($attendance->date)->format('d/m/Y') }}</td>
                            <td>
                                @if($attendance->status == 'present')
                                    <span class="badge bg-success">Présent</span>
                                @elseif($attendance->status == 'absent')
                                    <span class="badge bg-danger">Absent</span>
                                @elseif($attendance->status == 'late')
                                    <span class="badge bg-warning text-dark">En retard</span>
                                @elseif($attendance->status == 'half_day')
                                    <span class="badge bg-info">Demi-journée</span>
                                @endif
                            </td>
                            <td>{{ $attendance->note ?? '-' }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('attendances.edit', $attendance->id) }}" class="btn btn-sm btn-warning text-white">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $attendance->id }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>

                                <!-- Modal de confirmation de suppression -->
                                <div class="modal fade" id="deleteModal{{ $attendance->id }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $attendance->id }}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header bg-danger text-white">
                                                <h5 class="modal-title" id="deleteModalLabel{{ $attendance->id }}">Confirmer la suppression</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                Êtes-vous sûr de vouloir supprimer cet enregistrement de présence pour <strong>{{ $attendance->employee->nom }}</strong> du <strong>{{ \Carbon\Carbon::parse($attendance->date)->format('d/m/Y') }}</strong> ?
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                                <form action="{{ route('attendances.destroy', $attendance->id) }}" method="POST">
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
                            <td colspan="6" class="text-center">Aucun enregistrement de présence trouvé</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $attendances->links() ?? '' }}
            </div>
        </div>
    </div>
</div>
@endsection
