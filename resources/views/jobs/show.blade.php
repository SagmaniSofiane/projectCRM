@extends('layouts.app')

@section('title', 'Détails de l\'offre d\'emploi')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1>{{ $job->title }}</h1>
                <div>
                    <a href="{{ route('jobs.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-2"></i> Retour à la liste
                    </a>
                    <a href="{{ route('jobs.edit', $job->id) }}" class="btn btn-warning">
                        <i class="fas fa-edit mr-2"></i> Modifier
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Informations principales -->
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Informations sur l'offre d'emploi</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4 font-weight-bold">Département:</div>
                        <div class="col-md-8">{{ $job->department->name }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4 font-weight-bold">Type de contrat:</div>
                        <div class="col-md-8">{{ $job->contract_type }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4 font-weight-bold">Localisation:</div>
                        <div class="col-md-8">{{ $job->location }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4 font-weight-bold">Salaire:</div>
                        <div class="col-md-8">{{ $job->salary_range ?? 'Non spécifié' }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4 font-weight-bold">Date de publication:</div>
                        <div class="col-md-8">{{ optional($job->published_at)->format('d/m/Y') ?? 'Non publié' }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4 font-weight-bold">Date limite:</div>
                        <div class="col-md-8">{{ optional($job->deadline)->format('d/m/Y') ?? 'Non spécifiée' }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4 font-weight-bold">Statut:</div>
                        <div class="col-md-8">
                            @if($job->is_active)
                                <span class="badge badge-success">Actif</span>
                            @else
                                <span class="badge badge-secondary">Inactif</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Description et responsabilités -->
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Description du poste</h5>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <h6 class="font-weight-bold">Description:</h6>
                        <div>{!! nl2br(e($job->description)) !!}</div>
                    </div>
                    <div class="mb-4">
                        <h6 class="font-weight-bold">Responsabilités:</h6>
                        <div>{!! nl2br(e($job->responsibilities)) !!}</div>
                    </div>
                    <div class="mb-4">
                        <h6 class="font-weight-bold">Qualifications requises:</h6>
                        <div>{!! nl2br(e($job->requirements)) !!}</div>
                    </div>
                    <div>
                        <h6 class="font-weight-bold">Avantages:</h6>
                        <div>{!! nl2br(e($job->benefits)) !!}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistiques et informations complémentaires -->
        <div class="col-md-4">
            <!-- Statistiques -->
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Statistiques</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">


                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span>Entretiens planifiés:</span>
                        <span class="badge badge-warning">{{ $job->interviews_count }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span>Candidats présélectionnés:</span>
                        <span class="badge badge-success">{{ $job->shortlisted_count }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span>Vues de l'offre:</span>
                        <span class="badge badge-secondary">{{ $job->views_count ?? 0 }}</span>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Actions</h5>
                </div>
         
                        </form>
                    </div>
                </div>
            </div>

            <!-- Historique des modifications -->
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Historique</h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <small class="text-muted">Créé le {{ $job->created_at->format('d/m/Y à H:i') }}</small>
                        </li>
                        <li class="mb-2">
                            <small class="text-muted">Dernière modification le {{ $job->updated_at->format('d/m/Y à H:i') }}</small>
                        </li>
                        @if($job->published_at)
                            <li>
                                <small class="text-muted">Publié le {{ $job->published_at->format('d/m/Y à H:i') }}</small>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
