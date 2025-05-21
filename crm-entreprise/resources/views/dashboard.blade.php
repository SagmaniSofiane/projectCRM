@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">Tableau de bord</h1>

    <!-- Indicateurs clés -->
    <div class="row mb-4">
        <div class="col-md-3" actio>
            <div class="card card-dashboard border-primary mb-3">
                <div class="card-body text-center">
                    <i class="fas fa-users fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Total des employés</h5>
                    <h2 class="card-text">{{ $totalEmployees }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-dashboard border-success mb-3">
                <div class="card-body text-center">
                    <i class="fas fa-briefcase fa-3x text-success mb-3"></i>
                    <h5 class="card-title">Emplois disponibles</h5>
                    <h2 class="card-text">{{ $openJobs }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-dashboard border-info mb-3">
                <div class="card-body text-center">
                    <i class="fas fa-user-check fa-3x text-info mb-3"></i>
                    <h5 class="card-title">Employés présents</h5>
                    <h2 class="card-text">{{ $presentToday }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-dashboard border-warning mb-3">
                <div class="card-body text-center">
                    <i class="fas fa-user-times fa-3x text-warning mb-3"></i>
                    <h5 class="card-title">Employés absents</h5>
                    <h2 class="card-text">{{ $absentToday }}</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Contenu principal ici... -->
</div>
@endsection
