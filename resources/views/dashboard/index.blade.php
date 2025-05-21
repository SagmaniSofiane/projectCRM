@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">Tableau de bord</h1>

    <!-- Indicateurs clés -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card card-dashboard border-primary mb-3">
                <div class="card-body text-center">
                    <i class="fas fa-users fa-3x text-primary mb-3"></i>
                    <h5 class="card-title"><a href="/employees" style="color: inherit; text-decoration: none;">Total des employés</a></h5>
                    <h2 class="card-text">{{ $totalEmployees }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-dashboard border-success mb-3">
                <div class="card-body text-center">
                    <i class="fas fa-briefcase fa-3x text-success mb-3"></i>
                    <h5 class="card-title"><a href="/jobs" style="color: inherit; text-decoration: none;">Emplois disponibles</a></h5>
                    <h2 class="card-text">{{ $openJobs }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-dashboard border-info mb-3">
                <div class="card-body text-center">
                    <i class="fas fa-user-check fa-3x text-info mb-3"></i>
                    <h5 class="card-title"><a href="/attendances" style="color: inherit; text-decoration: none;">Employés présents</a></h5>
                    <h2 class="card-text">{{ $presentToday }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-dashboard border-warning mb-3">
                <div class="card-body text-center">
                    <i class="fas fa-user-times fa-3x text-warning mb-3"></i>
                    <h5 class="card-title"><a href="/attendances" style="color: inherit; text-decoration: none;">Employés absents</a> </h5>
                    <h2 class="card-text">{{ $absentToday }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Graphique des présences -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Statistiques de présence (cette semaine)</h5>
                </div>
                <div class="card-body">
                    <canvas id="attendanceChart" height="250">
                    <h2 class="card-text">{{ $presentToday  }}</h2>

                    </canvas>
                </div>
            </div>
        </div>

        <!-- Graphique des salaires -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Salaire moyen par département</h5>
                </div>
                <div class="card-body">
                    <canvas id="salaryChart" height="250">
                    <h2 class="card-text">{{ number_format($averageSalary ?? 0, 2, ',', ' ') }} DH</h2>

                    </canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Entretiens de la semaine -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Entretiens prévus cette semaine</h5>
                </div>
                <div class="card-body">
                    @if(count($interviewsThisWeek) > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Candidat</th>
                                        <th>Poste</th>
                                        <th>Intervieweur</th>
                                        <th>Date & Heure</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($interviewsThisWeek as $interview)
                                        <tr>
                                            <td>{{ $interview->candidate_name }}</td>
                                            <td>{{ $interview->position }}</td>
                                            <td>{{ $interview->employee->nom}}</td>
                                            <td>{{ $interview->scheduled_at->format('d/m/Y H:i') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-center">Aucun entretien prévu cette semaine</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Nouveaux employés -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Employés récemment ajoutés</h5>
                </div>
                <div class="card-body">
                    @if(count($recentEmployees) > 0)
                        <div class="list-group">
                            @foreach($recentEmployees as $employee)
                                <a href="{{ route('employees.show', $employee->id) }}" class="list-group-item list-group-item-action">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1">{{ $employee->nom }}</h6>
                                        <small>{{ $employee->created_at->diffForHumans() }}</small>
                                    </div>
                                    <p class="mb-1">{{ $employee->position }} - {{ $employee->department_id }}</p>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <p class="text-center">Aucun employé récent</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Graphique des présences (exemple - à adapter avec vos données réelles)
    const attendanceCtx = document.getElementById('attendanceChart').getContext('2d');
    const attendanceChart = new Chart(attendanceCtx, {
        type: 'bar',
        data: {
            labels: ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi'],
            datasets: [
                {
                    label: 'Présents',
                    backgroundColor: 'rgba(75, 192, 192, 0.5)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 1,
                    data: [42, 45, 40, 44, 39]
                },
                {
                    label: 'Absents',
                    backgroundColor: 'rgba(255, 159, 64, 0.5)',
                    borderColor: 'rgba(255, 159, 64, 1)',
                    borderWidth: 1,
                    data: [3, 2, 5, 1, 6]
                }
            ]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // Graphique des salaires par département (exemple - à adapter avec vos données réelles)
    const salaryCtx = document.getElementById('salaryChart').getContext('2d');
    const salaryChart = new Chart(salaryCtx, {
        type: 'pie',
        data: {
            labels: ['IT', 'RH', 'Marketing', 'Finance', 'Production'],
            datasets: [{
                data: [55000, 45000, 48000, 52000, 42000],
                backgroundColor: [
                    'rgba(255, 99, 132, 0.5)',
                    'rgba(54, 162, 235, 0.5)',
                    'rgba(255, 206, 86, 0.5)',
                    'rgba(75, 192, 192, 0.5)',
                    'rgba(153, 102, 255, 0.5)'
                ],
                borderColor: [
                    'rgba(255, 99, 132, 1)',
                    'rgba(54, 162, 235, 1)',
                    'rgba(255, 206, 86, 1)',
                    'rgba(75, 192, 192, 1)',
                    'rgba(153, 102, 255, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'right',
                }
            }
        }
    });
</script>
@endsection
