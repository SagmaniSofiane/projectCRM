@extends('layouts.app')

@section('title', 'Détails de l\'employé')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-10 mx-auto">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 text-primary fw-bold">
                            <i class="fas fa-user me-2"></i>Détails de l'employé
                        </h5>
                        <div>
                            <a href="{{ route('employees.edit', $employee->id) }}" class="btn btn-warning text-white me-2">
                                <i class="fas fa-edit me-1"></i> Modifier
                            </a>
                            <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-1"></i> Retour à la liste
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-4 mb-4">
                            <div class="card h-100">
                                <div class="card-body text-center">
                                    <div class="mb-3">
                                        @if($employee->profile_photo)
                                            <img src="{{ asset('storage/' . $employee->profile_photo) }}" class="rounded-circle img-thumbnail mx-auto" style="width: 150px; height: 150px; object-fit: cover;" alt="Photo de profil">
                                        @else
                                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 150px; height: 150px; font-size: 64px;">
                                                {{ strtoupper(substr($employee->nom, 0, 1)) }}
                                            </div>
                                        @endif
                                    </div>
                                    <h4 class="fw-bold">{{ $employee->nom }}</h4>
                                    <p class="text-muted mb-2">{{ $employee->position }}</p>
                                    <span class="badge bg-info px-3 py-2 mb-3">{{ $employee->department->name }}</span>

                                    <div class="d-flex justify-content-center gap-2 mt-3">
                                        @if($employee->email)
                                            <a href="mailto:{{ $employee->email }}" class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip" title="Envoyer un email">
                                                <i class="fas fa-envelope"></i>
                                            </a>
                                        @endif
                                        @if($employee->phone)
                                            <a href="tel:{{ $employee->phone }}" class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip" title="Appeler">
                                                <i class="fas fa-phone"></i>
                                            </a>
                                        @endif
                                        <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal" data-bs-toggle="tooltip" title="Supprimer">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-8">
                            <div class="card mb-4">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0 fw-bold"><i class="fas fa-info-circle me-2"></i>Informations personnelles</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <div class="d-flex">
                                                <div class="text-muted" style="width: 40%;">Email :</div>
                                                <div class="fw-medium">{{ $employee->email }}</div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <div class="d-flex">
                                                <div class="text-muted" style="width: 40%;">Téléphone :</div>
                                                <div class="fw-medium">{{ $employee->phone ?? 'Non renseigné' }}</div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <div class="d-flex">
                                                <div class="text-muted" style="width: 40%;">Date d'embauche :</div>
                                                <div class="fw-medium">{{ \Carbon\Carbon::parse($employee->effective_date)->format('d/m/Y') }}</div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <div class="d-flex">
                                                <div class="text-muted" style="width: 40%;">Ancienneté :</div>
                                                <div class="fw-medium">{{ \Carbon\Carbon::parse($employee->effective_date)->diffForHumans(null, true) }}</div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <div class="d-flex">
                                                <div class="text-muted" style="width: 40%;">Statut :</div>
                                                <div class="fw-medium">
                                                    @if($employee->status == 'actif')
                                                        <span class="badge bg-success">Actif</span>
                                                    @elseif($employee->status == 'inactif')
                                                        <span class="badge bg-danger">Inactif</span>
                                                    @elseif($employee->status == 'congé')
                                                        <span class="badge bg-warning text-dark">En congé</span>
                                                    @else
                                                        <span class="badge bg-secondary">{{ $employee->status }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        @if($employee->salary)
                                        <div class="col-md-6 mb-3">
                                            <div class="d-flex">
                                                <div class="text-muted" style="width: 40%;">Salaire :</div>
                                                <div class="fw-medium">{{ number_format($employee->salary, 2, ',', ' ') }} €</div>
                                            </div>
                                        </div>
                                        @endif
                                        @if($employee->address)
                                        <div class="col-12 mb-1">
                                            <div class="d-flex">
                                                <div class="text-muted" style="width: 20%;">Adresse :</div>
                                                <div class="fw-medium">{{ $employee->address }}</div>
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            @if($employee->notes)
                            <div class="card mb-4">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0 fw-bold"><i class="fas fa-sticky-note me-2"></i>Notes</h6>
                                </div>
                                <div class="card-body">
                                    <p class="card-text">{{ $employee->notes }}</p>
                                </div>
                            </div>
                            @endif

                            <div class="card">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0 fw-bold"><i class="fas fa-history me-2"></i>Historique</h6>
                                </div>
                                <div class="card-body">
                                    <div class="timeline">
                                        <div class="timeline-item">
                                            <div class="timeline-marker bg-success"></div>
                                            <div class="timeline-content">
                                                <h6 class="timeline-title">Embauche</h6>
                                                <p class="timeline-date text-muted">{{ \Carbon\Carbon::parse($employee->effective_date)->format('d/m/Y') }}</p>
                                                <p>A rejoint l'entreprise en tant que {{ $employee->position }}</p>
                                            </div>
                                        </div>

                                        @if(isset($employee->updated_at) && $employee->updated_at != $employee->created_at)
                                        <div class="timeline-item">
                                            <div class="timeline-marker bg-primary"></div>
                                            <div class="timeline-content">
                                                <h6 class="timeline-title">Dernière mise à jour</h6>
                                                <p class="timeline-date text-muted">{{ \Carbon\Carbon::parse($employee->updated_at)->format('d/m/Y H:i') }}</p>
                                                <p>Informations de l'employé mises à jour</p>
                                            </div>
                                        </div>
                                        @endif

                                        <!-- Vous pouvez ajouter d'autres événements ici -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de confirmation de suppression -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteModalLabel">
                    <i class="fas fa-exclamation-triangle me-2"></i>Confirmer la suppression
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Êtes-vous sûr de vouloir supprimer l'employé <strong>{{ $employee->nom }}</strong> ?</p>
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

<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline-item {
    position: relative;
    padding-bottom: 25px;
}

.timeline-item:last-child {
    padding-bottom: 0;
}

.timeline-marker {
    position: absolute;
    width: 15px;
    height: 15px;
    border-radius: 50%;
    left: -30px;
    top: 5px;
}

.timeline-item:not(:last-child)::after {
    content: '';
    position: absolute;
    left: -23px;
    top: 24px;
    height: calc(100% - 24px);
    width: 2px;
    background-color: #e9ecef;
}

.timeline-title {
    margin-bottom: 5px;
}

.timeline-date {
    font-size: 0.85rem;
    margin-bottom: 10px;
}
</style>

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
