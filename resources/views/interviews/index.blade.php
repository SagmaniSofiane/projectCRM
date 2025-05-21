@extends('layouts.app')

@section('title', 'Liste des Entretiens')

@section('content')
<main class="bg-light min-vh-100 py-5">
    <div class="container">
        <!-- En-tête -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="fw-bold text-dark">Gestion des Entretiens</h1>
            <a href="{{ route('interviews.create') }}" class="btn btn-primary d-flex align-items-center">
                <i class="fas fa-plus me-2"></i> Nouvel Entretien
            </a>
        </div>

        <!-- Statistiques -->
        <section class="mb-5">
            <div class="row">
                <div class="col-md-4 mb-3 mb-md-0">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-3">
                                <h2 class="h5 fw-semibold">Entretiens Programmés</h2>
                                <div class="p-2 rounded-circle bg-primary bg-opacity-10 text-primary">
                                    <i class="fas fa-calendar-check"></i>
                                </div>
                            </div>
                            <p class="h2 fw-bold">{{ $scheduledCount }}</p>
                            <div class="text-muted small">Cette semaine</div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-3 mb-md-0">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-3">
                                <h2 class="h5 fw-semibold">Entretiens Terminés</h2>
                                <div class="p-2 rounded-circle bg-success bg-opacity-10 text-success">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                            </div>
                            <p class="h2 fw-bold">{{ $completedCount }}</p>
                            <div class="text-muted small">Ce mois-ci</div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-3">
                                <h2 class="h5 fw-semibold">Taux de Recrutement</h2>
                                <div class="p-2 rounded-circle bg-purple bg-opacity-10 text-purple">
                                    <i class="fas fa-chart-line"></i>
                                </div>
                            </div>
                            <p class="h2 fw-bold">{{ $recruitmentRate }}%</p>
                            <div class="text-muted small">Dernier trimestre</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Graphiques -->
        <section class="mb-5">
            <div class="row">
                <div class="col-md-6 mb-3 mb-md-0">
                    <div class="card">
                        <div class="card-body">
                            <h2 class="h5 fw-semibold mb-3">Entretiens par Poste</h2>
                            <div style="height: 300px;">
                                <canvas id="positionChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h2 class="h5 fw-semibold mb-3">Statut des Entretiens</h2>
                            <div style="height: 300px;">
                                <canvas id="statusChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Filtres -->
        <section class="mb-5">
            <div class="card">
                <div class="card-body">
                    <h2 class="h5 fw-semibold mb-3">Filtres</h2>
                    <form action="{{ route('interviews.index') }}" method="GET">
                        <div class="row">
                            <div class="col-md-3 mb-3 mb-md-0">
                                <label class="form-label" for="position">Poste</label>
                                <select id="position" name="position" class="form-select">
                                    <option value="">Tous les postes</option>
                                    @foreach($positions as $position)
                                        <option value="{{ $position }}" {{ request('position') == $position ? 'selected' : '' }}>{{ $position }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3 mb-3 mb-md-0">
                                <label class="form-label" for="employee">Intervieweur</label>
                                <select id="employee" name="employee_id" class="form-select">
                                    <option value="">Tous les intervieweurs</option>
                                    @foreach($employees as $employee)
                                        <option value="{{ $employee->id }}" {{ request('employee_id') == $employee->id ? 'selected' : '' }}>{{ $employee->prenom }} {{ $employee->nom }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3 mb-3 mb-md-0">
                                <label class="form-label" for="status">Statut</label>
                                <select id="status" name="status" class="form-select">
                                    <option value="">Tous les statuts</option>
                                    <option value="scheduled" {{ request('status') == 'scheduled' ? 'selected' : '' }}>Programmé</option>
                                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Terminé</option>
                                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Annulé</option>
                                </select>
                            </div>

                            <div class="col-md-3 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-filter me-2"></i> Filtrer
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </section>

        <!-- Tableau des Entretiens -->
        <section>
            <div class="card">
                <div class="card-header bg-white py-3">
                    <h2 class="h5 fw-semibold m-0">Liste des Entretiens</h2>
                </div>

                @if($interviews->count() > 0)
                    <di class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Candidat</th>
                                    <th>Poste</th>
                                    <th>Intervieweur</th>
                                    <th>Date</th>
                                    <th>Statut</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($interviews as $interview)
                                    <tr>
                                        <td>
                            {{ $interview->candidate_name}}

                                        </td>

                                        <td>{{ $interview->position }}</td>
                                        <td>{{ $interview->employee->prenom }} {{ $interview->employee->nom }}</td>
                                        <td>{{ $interview->scheduled_at->format('d/m/Y H:i') }}</td>
                                        <td>
                                            @if($interview->status == 'scheduled')
                                                <span class="badge bg-primary text-white">Programmé</span>
                                            @elseif($interview->status == 'completed')
                                                <span class="badge bg-success text-white">Terminé</span>
                                            @else
                                                <span class="badge bg-danger text-white">Annulé</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <div class="btn-group">
                                                <a href="{{ route('interviews.show', $interview) }}" class="btn btn-sm btn-outline-primary" title="Voir">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('interviews.edit', $interview) }}" class="btn btn-sm btn-outline-success" title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('interviews.destroy', $interview) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet entretien?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="card-footer">
                        {{ $interviews->links() }}
                    </div>
                @else
                    <div class="card-body text-center text-muted">
                        Aucun entretien trouvé.
                    </div>
                @endif
            </div>
        </section>
    </div>
</main>

@push('scripts')
<script>
    // Données pour les graphiques
    const positionData = {
        labels: {!! json_encode($positionStats->pluck('position')) !!},
        datasets: [{
            label: 'Entretiens par poste',
            data: {!! json_encode($positionStats->pluck('count')) !!},
            backgroundColor: [
                'rgba(13, 110, 253, 0.5)',
                'rgba(220, 53, 69, 0.5)',
                'rgba(25, 135, 84, 0.5)',
                'rgba(255, 193, 7, 0.5)',
                'rgba(111, 66, 193, 0.5)'
            ],
            borderColor: [
                'rgba(13, 110, 253, 1)',
                'rgba(220, 53, 69, 1)',
                'rgba(25, 135, 84, 1)',
                'rgba(255, 193, 7, 1)',
                'rgba(111, 66, 193, 1)'
            ],
            borderWidth: 1
        }]
    };

    const statusData = {
        labels: ['Programmé', 'Terminé', 'Annulé'],
        datasets: [{
            label: 'Statut des entretiens',
            data: [
                {{ $statusStats['scheduled'] ?? 0 }},
                {{ $statusStats['completed'] ?? 0 }},
                {{ $statusStats['cancelled'] ?? 0 }}
            ],
            backgroundColor: [
                'rgba(13, 110, 253, 0.5)',
                'rgba(25, 135, 84, 0.5)',
                'rgba(220, 53, 69, 0.5)'
            ],
            borderColor: [
                'rgba(13, 110, 253, 1)',
                'rgba(25, 135, 84, 1)',
                'rgba(220, 53, 69, 1)'
            ],
            borderWidth: 1
        }]
    };

    // Création des graphiques
    document.addEventListener('DOMContentLoaded', function() {
        const positionCtx = document.getElementById('positionChart').getContext('2d');
        const statusCtx = document.getElementById('statusChart').getContext('2d');

        new Chart(positionCtx, {
            type: 'bar',
            data: positionData,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        precision: 0
                    }
                }
            }
        });

        new Chart(statusCtx, {
            type: 'doughnut',
            data: statusData,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    });
</script>
@endpush
@endsection
