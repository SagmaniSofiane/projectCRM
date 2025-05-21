@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('styles')
<style>
    .dashboard-container {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    .dashboard-title {
        color: #2c3e50;
        font-weight: 700;
        margin-bottom: 30px;
        position: relative;
        padding-bottom: 15px;
    }

    .dashboard-title:after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100px;
        height: 3px;
        background: linear-gradient(90deg, #3498db, #9b59b6);
        border-radius: 3px;
    }

    .card-dashboard {
        border: none;
        border-radius: 15px;
        overflow: hidden;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        height: 100%;
    }

    .card-dashboard:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.12);
    }

    .card-primary {
        background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
    }

    .card-success {
        background: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%);
    }

    .card-info {
        background: linear-gradient(135deg, #9b59b6 0%, #8e44ad 100%);
    }

    .card-warning {
        background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%);
    }

    .card-body {
        padding: 30px 20px;
        position: relative;
        z-index: 2;
    }

    .card-icon {
        font-size: 3rem;
        margin-bottom: 15px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        width: 80px;
        height: 80px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
    }

    .card-title {
        font-size: 1rem;
        font-weight: 600;
        color: rgba(255, 255, 255, 0.8);
        margin-bottom: 10px;
    }

    .card-value {
        font-size: 2.5rem;
        font-weight: 700;
        color: #ffffff;
        margin-bottom: 0;
    }

    .overlay-image {
        position: absolute;
        bottom: 0;
        right: 0;
        width: 100px;
        height: 100px;
        opacity: 0.15;
        z-index: 1;
    }

    .recent-activity {
        background: #ffffff;
        border-radius: 15px;
        padding: 25px;
        margin-top: 30px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }

    .activity-item {
        display: flex;
        align-items: center;
        padding: 15px 0;
        border-bottom: 1px solid #f1f1f1;
    }

    .activity-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        flex-shrink: 0;
    }

    .bg-soft-primary { background-color: rgba(52, 152, 219, 0.15); color: #3498db; }
    .bg-soft-success { background-color: rgba(46, 204, 113, 0.15); color: #2ecc71; }
    .bg-soft-info { background-color: rgba(155, 89, 182, 0.15); color: #9b59b6; }
    .bg-soft-warning { background-color: rgba(243, 156, 18, 0.15); color: #f39c12; }

    .activity-info h5 {
        margin-bottom: 5px;
        font-size: 0.95rem;
        font-weight: 600;
    }

    .activity-info p {
        margin-bottom: 0;
        font-size: 0.8rem;
        color: #7f8c8d;
    }

    .quick-actions {
        margin-top: 30px;
    }

    .action-btn {
        border-radius: 10px;
        padding: 12px 20px;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }

    .action-btn i {
        margin-right: 10px;
    }

    .action-btn:hover {
        transform: translateY(-3px);
    }
</style>
@endsection

@section('content')
<div class="container-fluid py-4">
    <div class="dashboard-container">
        <h1 class="dashboard-title">Tableau de bord</h1>

        <!-- Indicateurs clés -->
        <div class="row mb-4">
            <div class="col-md-3 mb-4">
                <div class="card-dashboard card-primary">
                    <div class="card-body">
                        <div class="card-icon">
                            <i class="fas fa-users text-white"></i>
                        </div>
                        <h5 class="card-title">Total des employés</h5>
                        <h2 class="card-value">{{ $totalEmployees }}</h2>
                        <img src="{{ asset('images/users-pattern.svg') }}" class="overlay-image" alt="">
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-4">
                <div class="card-dashboard card-success">
                    <div class="card-body">
                        <div class="card-icon">
                            <i class="fas fa-briefcase text-white"></i>
                        </div>
                        <h5 class="card-title"><a href="http://127.0.0.1:8000/jobs">Emplois disponibles</a></h5>
                        <h2 class="card-value">{{ $openJobs }}</h2>
                        <img src="{{ asset('images/job-pattern.svg') }}" class="overlay-image" alt="">
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-4">
                <div class="card-dashboard card-info">
                    <div class="card-body">
                        <div class="card-icon">
                            <i class="fas fa-user-check text-white"></i>
                        </div>
                        <h5 class="card-title"><a href="http://127.0.0.1:8000/attendances">Employés présents</a></h5>
                        <h2 class="card-value">{{ $presentToday }}</h2>
                        <img src="{{ asset('images/present-pattern.svg') }}" class="overlay-image" alt="">
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-4">
                <div class="card-dashboard card-warning">
                    <div class="card-body">
                        <div class="card-icon">
                            <i class="fas fa-user-times text-white"></i>
                        </div>
                        <h5 class="card-title"><a href="http://127.0.0.1:8000/attendances?employee_id=&department=&status=absent">Employés absents</a></h5>
                        <h2 class="card-value">{{ $absentToday }}</h2>
                        <img src="{{ asset('images/absent-pattern.svg') }}" class="overlay-image" alt="">
                    </div>
                </div>
            </div>
        </div>

        <!-- Activités récentes -->
        <div class="row">
            <div class="col-md-8">
                <div class="recent-activity">
                    <h4 class="mb-4">Activités récentes</h4>

                    <div class="activity-item">
                        <div class="activity-icon bg-soft-primary">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <div class="activity-info">
                            <h5>Nouveau recrutement</h5>
                            <p>Sophie Martin a rejoint l'équipe de développement</p>
                        </div>
                        <small class="text-muted ml-auto">Il y a 2 heures</small>
                    </div>

                    <div class="activity-item">
                        <div class="activity-icon bg-soft-success">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="activity-info">
                            <h5>Projet terminé</h5>
                            <p>Refonte du site web terminée avec succès</p>
                        </div>
                        <small class="text-muted ml-auto">Hier</small>
                    </div>

                    <div class="activity-item">
                        <div class="activity-icon bg-soft-info">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <div class="activity-info">
                            <h5>Rapport mensuel</h5>
                            <p>Le rapport d'avril est maintenant disponible</p>
                        </div>
                        <small class="text-muted ml-auto">Il y a 2 jours</small>
                    </div>

                    <div class="activity-item">
                        <div class="activity-icon bg-soft-warning">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <div class="activity-info">
                            <h5>Réunion planifiée</h5>
                            <p>Réunion trimestrielle le 15 mai à 14h00</p>
                        </div>
                        <small class="text-muted ml-auto">Il y a 3 jours</small>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="quick-actions">
                    <h4 class="mb-4">Actions rapides</h4>

                    <div class="d-grid gap-3">
                        <a href="{{ route('employees.create') }}" class="btn btn-primary action-btn">
                            <i class="fas fa-user-plus"></i> Ajouter un employé
                        </a>

                        <a href="{{ route('jobs.create') }}" class="btn btn-success action-btn">
                            <i class="fas fa-plus-circle"></i> Créer un poste
                        </a>

                        <a href="{{ route('reports.generate') }}" class="btn btn-info action-btn">
                            <i class="fas fa-file-export"></i> Générer un rapport
                        </a>

                        <a href="{{ route('settings') }}" class="btn btn-secondary action-btn">
                            <i class="fas fa-cog"></i> Paramètres
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Animation des compteurs
    document.addEventListener('DOMContentLoaded', function() {
        const valueElements = document.querySelectorAll('.card-value');

        valueElements.forEach(element => {
            const finalValue = parseInt(element.textContent);
            let currentValue = 0;
            const duration = 1500;
            const frameRate = 30;
            const totalFrames = duration / (1000 / frameRate);
            const increment = finalValue / totalFrames;

            function updateCounter() {
                if (currentValue < finalValue) {
                    currentValue += increment;
                    element.textContent = Math.floor(currentValue);
                    requestAnimationFrame(updateCounter);
                } else {
                    element.textContent = finalValue;
                }
            }

            updateCounter();
        });
    });
</script>
@endsection
