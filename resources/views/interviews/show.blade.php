@extends('layouts.app')

@section('title', 'Détails de l\'Entretien')

@section('content')
<main class="bg-light min-vh-100 py-5">
    <div class="container">
        <!-- En-tête -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="fw-bold text-dark">Détails de l'Entretien</h1>
            <div>
                <a href="{{ route('interviews.edit', $interview) }}" class="btn btn-outline-success me-2">
                    <i class="fas fa-edit me-2"></i> Modifier
                </a>
                <a href="{{ route('interviews.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i> Retour à la liste
                </a>
            </div>
        </div>

        <!-- Statut et informations générales -->
        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center">
                            @if($interview->status == 'scheduled')
                                <div class="p-3 rounded-circle bg-primary bg-opacity-10 text-primary me-3">
                                    <i class="fas fa-calendar-check fs-4"></i>
                                </div>
                                <div>
                                    <h2 class="h5 mb-1">Entretien Programmé</h2>
                                    <p class="mb-0 text-muted">Le {{ $interview->scheduled_at->format('d/m/Y à H:i') }}</p>
                                </div>
                            @elseif($interview->status == 'completed')
                                <div class="p-3 rounded-circle bg-success bg-opacity-10 text-success me-3">
                                    <i class="fas fa-check-circle fs-4"></i>
                                </div>
                                <div>
                                    <h2 class="h5 mb-1">Entretien Terminé</h2>
                                    <p class="mb-0 text-muted">Réalisé le {{ $interview->scheduled_at->format('d/m/Y à H:i') }}</p>
                                </div>
                            @else
                                <div class="p-3 rounded-circle bg-danger bg-opacity-10 text-danger me-3">
                                    <i class="fas fa-times-circle fs-4"></i>
                                </div>
                                <div>
                                    <h2 class="h5 mb-1">Entretien Annulé</h2>
                                    <p class="mb-0 text-muted">Prévu le {{ $interview->scheduled_at->format('d/m/Y à H:i') }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-6 text-md-end mt-3 mt-md-0">
                        <div class="text-muted mb-1">Créé le {{ $interview->created_at->format('d/m/Y à H:i') }}</div>
                        <div class="text-muted">Dernière mise à jour le {{ $interview->updated_at->format('d/m/Y à H:i') }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Détails du candidat -->
            <div class="col-md-6 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h2 class="h5 fw-semibold m-0">
                            <i class="fas fa-user me-2 text-primary"></i> Informations du Candidat
                        </h2>
                    </div>
                    <div class="card-body">
                        <div class="mb-3 pb-3 border-bottom">
                            <div class="d-flex align-items-center">
                                <div class="p-3 rounded-circle bg-light me-3 text-center" style="width: 60px; height: 60px;">
                                    <span class="fw-bold fs-4">{{ strtoupper(substr($interview->candidate_name, 0, 1)) }}</span>
                                </div>
                                <div>
                                    <h3 class="h5 mb-1">{{ $interview->candidate_name }}</h3>
                                    <p class="mb-0 text-primary">{{ $interview->position }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex mb-2">
                                <div class="text-muted" style="width: 120px;">
                                    <i class="fas fa-envelope me-2"></i> Email:
                                </div>
                                <div class="fw-semibold">{{ $interview->candidate_email }}</div>
                            </div>

                            @if($interview->candidate_phone)
                            <div class="d-flex mb-2">
                                <div class="text-muted" style="width: 120px;">
                                    <i class="fas fa-phone me-2"></i> Téléphone:
                                </div>
                                <div class="fw-semibold">{{ $interview->candidate_phone }}</div>
                            </div>
                            @endif

                            <div class="d-flex mb-2">
                                <div class="text-muted" style="width: 120px;">
                                    <i class="fas fa-briefcase me-2"></i> Poste:
                                </div>
                                <div class="fw-semibold">{{ $interview->position }}</div>
                            </div>
                        </div>

                        @if($interview->cv_url)
                        <div class="d-grid gap-2">
                            <a href="{{ $interview->cv_url }}" target="_blank" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-file-alt me-2"></i> Consulter le CV
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Détails de l'entretien -->
            <div class="col-md-6 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h2 class="h5 fw-semibold m-0">
                            <i class="fas fa-calendar-alt me-2 text-primary"></i> Détails de l'Entretien
                        </h2>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="d-flex mb-2">
                                <div class="text-muted" style="width: 120px;">
                                    <i class="fas fa-user-tie me-2"></i> Intervieweur:
                                </div>
                                <div class="fw-semibold">{{ $interview->employee->prenom }} {{ $interview->employee->nom }}</div>
                            </div>

                            <div class="d-flex mb-2">
                                <div class="text-muted" style="width: 120px;">
                                    <i class="fas fa-clock me-2"></i> Date et heure:
                                </div>
                                <div class="fw-semibold">{{ $interview->scheduled_at->format('d/m/Y à H:i') }}</div>
                            </div>

                            @if($interview->location)
                            <div class="d-flex mb-2">
                                <div class="text-muted" style="width: 120px;">
                                    <i class="fas fa-map-marker-alt me-2"></i> Lieu:
                                </div>
                                <div class="fw-semibold">{{ $interview->location }}</div>
                            </div>
                            @endif

                            <div class="d-flex mb-2">
                                <div class="text-muted" style="width: 120px;">
                                    <i class="fas fa-tag me-2"></i> Type:
                                </div>
                                <div class="fw-semibold">
                                    @if($interview->type == 'first')
                                        Premier entretien
                                    @elseif($interview->type == 'technical')
                                        Entretien technique
                                    @elseif($interview->type == 'final')
                                        Entretien final
                                    @else
                                        Autre
                                    @endif
                                </div>
                            </div>

                            <div class="d-flex mb-2">
                                <div class="text-muted" style="width: 120px;">
                                    <i class="fas fa-info-circle me-2"></i> Statut:
                                </div>
                                <div class="fw-semibold">
                                    @if($interview->status == 'scheduled')
                                        <span class="badge bg-primary">Programmé</span>
                                    @elseif($interview->status == 'completed')
                                        <span class="badge bg-success">Terminé</span>
                                    @else
                                        <span class="badge bg-danger">Annulé</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        @if($interview->notes)
                        <div class="mt-3 pt-3 border-top">
                            <h3 class="h6 fw-semibold">Notes:</h3>
                            <p class="mb-0">{{ $interview->notes }}</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Évaluation (visible uniquement si l'entretien est terminé) -->
        @if($interview->status == 'completed')
        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-white py-3">
                <h2 class="h5 fw-semibold m-0">
                    <i class="fas fa-star me-2 text-warning"></i> Évaluation du Candidat
                </h2>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h3 class="h6 fw-semibold mb-3">Compétences techniques</h3>
                        <div class="d-flex">
                            @for ($i = 1; $i <= 5; $i++)
                                @if ($i <= ($interview->skills_rating ?? 0))
                                    <i class="fas fa-star text-warning me-1"></i>
                                @else
                                    <i class="far fa-star text-muted me-1"></i>
                                @endif
                            @endfor
                            <span class="ms-2 fw-semibold">{{ $interview->skills_rating ?? 0 }}/5</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h3 class="h6 fw-semibold mb-3">Adéquation culturelle</h3>
                        <div class="d-flex">
                            @for ($i = 1; $i <= 5; $i++)
                                @if ($i <= ($interview->cultural_fit_rating ?? 0))
                                    <i class="fas fa-star text-warning me-1"></i>
                                @else
                                    <i class="far fa-star text-muted me-1"></i>
                                @endif
                            @endfor
                            <span class="ms-2 fw-semibold">{{ $interview->cultural_fit_rating ?? 0 }}/5</span>
                        </div>
                    </div>
                </div>

                @if($interview->evaluation)
                <div class="mb-4">
                    <h3 class="h6 fw-semibold">Commentaires d'évaluation</h3>
                    <p>{{ $interview->evaluation }}</p>
                </div>
                @endif

                @if($interview->recommendation)
                <div class="mb-3">
                    <h3 class="h6 fw-semibold">Recommandation</h3>
                    <div class="mt-2">
                        @if($interview->recommendation == 'hire')
                            <span class="badge bg-success py-2 px-3">
                                <i class="fas fa-thumbs-up me-2"></i> Recommandé pour embauche
                            </span>
                        @elseif($interview->recommendation == 'consider')
                            <span class="badge bg-warning py-2 px-3 text-dark">
                                <i class="fas fa-balance-scale me-2"></i> À considérer
                            </span>
                        @elseif($interview->recommendation == 'reject')
                            <span class="badge bg-danger py-2 px-3">
                                <i class="fas fa-thumbs-down me-2"></i> Non recommandé
                            </span>
                        @endif
                    </div>
                </div>
                @endif
            </div>
        </div>
        @endif

        <!-- Actions -->
        <div class="d-flex justify-content-between">
            <form action="{{ route('interviews.destroy', $interview) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet entretien?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger">
                    <i class="fas fa-trash me-2"></i> Supprimer
                </button>
            </form>

            <div>
                @if($interview->status == 'scheduled')
                <form action="{{ route('interviews.update', $interview) }}" method="POST" class="d-inline me-2">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="candidate_name" value="{{ $interview->candidate_name }}">
                    <input type="hidden" name="candidate_email" value="{{ $interview->candidate_email }}">
                    <input type="hidden" name="candidate_phone" value="{{ $interview->candidate_phone }}">
                    <input type="hidden" name="position" value="{{ $interview->position }}">
                    <input type="hidden" name="employee_id" value="{{ $interview->employee_id }}">
                    <input type="hidden" name="scheduled_at" value="{{ $interview->scheduled_at->format('Y-m-d\TH:i') }}">
                    <input type="hidden" name="location" value="{{ $interview->location }}">
                    <input type="hidden" name="type" value="{{ $interview->type }}">
                    <input type="hidden" name="notes" value="{{ $interview->notes }}">
                    <input type="hidden" name="status" value="completed">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check-circle me-2"></i> Marquer comme terminé
                    </button>
                </form>
                @endif

                <a href="{{ route('interviews.edit', $interview) }}" class="btn btn-primary">
                    <i class="fas fa-edit me-2"></i> Modifier
                </a>
            </div>
        </div>
    </div>
</main>
@endsection
