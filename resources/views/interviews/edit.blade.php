@extends('layouts.app')

@section('title', 'Modifier un Entretien')

@section('content')
<main class="bg-light min-vh-100 py-5">
    <div class="container">
        <!-- En-tête -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="fw-bold text-dark">Modifier l'Entretien</h1>
            <div>
                <a href="{{ route('interviews.show', $interview) }}" class="btn btn-outline-primary me-2">
                    <i class="fas fa-eye me-2"></i> Voir
                </a>
                <a href="{{ route('interviews.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i> Retour à la liste
                </a>
            </div>
        </div>

        <!-- Formulaire de modification -->
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('interviews.update', $interview) }}" method="POST">
                    @csrf
                    @method('PUT')

                    @if ($errors->any())
                    <div class="alert alert-danger mb-4">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <!-- Statut actuel -->
                    <div class="alert alert-info d-flex align-items-center mb-4">
                        <i class="fas fa-info-circle me-3 fs-4"></i>
                        <div>
                            <strong>Statut actuel:</strong>
                            @if($interview->status == 'scheduled')
                                <span class="badge bg-primary">Programmé</span>
                            @elseif($interview->status == 'completed')
                                <span class="badge bg-success">Terminé</span>
                            @else
                                <span class="badge bg-danger">Annulé</span>
                            @endif
                            - Créé le {{ $interview->created_at->format('d/m/Y à H:i') }}
                        </div>
                    </div>

                    <div class="row">
                        <!-- Informations sur le candidat -->
                        <div class="col-md-6">
                            <h2 class="h5 fw-semibold mb-3">Informations du Candidat</h2>

                            <div class="mb-3">
                                <label for="candidate_name" class="form-label">Nom complet du candidat <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('candidate_name') is-invalid @enderror"
                                    id="candidate_name" name="candidate_name" value="{{ old('candidate_name', $interview->candidate_name) }}" required>
                                @error('candidate_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="candidate_email" class="form-label">Email du candidat <span class="text-danger">*</span></label>
                                <input type="email" class="form-control @error('candidate_email') is-invalid @enderror"
                                    id="candidate_email" name="candidate_email" value="{{ old('candidate_email', $interview->candidate_email) }}" required>
                                @error('candidate_email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="candidate_phone" class="form-label">Téléphone du candidat</label>
                                <input type="tel" class="form-control @error('candidate_phone') is-invalid @enderror"
                                    id="candidate_phone" name="candidate_phone" value="{{ old('candidate_phone', $interview->candidate_phone) }}">
                                @error('candidate_phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            
                            </div>

                            <div class="mb-3">
                                <label for="cv_url" class="form-label">Lien vers le CV</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-link"></i></span>
                                    <input type="url" class="form-control @error('cv_url') is-invalid @enderror"
                                        id="cv_url" name="cv_url" value="{{ old('cv_url', $interview->cv_url) }}">
                                </div>
                                @error('cv_url')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Lien vers le CV dans votre système de gestion documentaire</div>
                            </div>
                        </div>

                        <!-- Détails de l'entretien -->
                        <div class="col-md-6">
                            <h2 class="h5 fw-semibold mb-3">Détails de l'Entretien</h2>

                            <div class="mb-3">
                                <label for="employee_id" class="form-label">Intervieweur <span class="text-danger">*</span></label>
                                <select class="form-select @error('employee_id') is-invalid @enderror"
                                    id="employee_id" name="employee_id" required>
                                    <option value="" disabled>Sélectionnez un intervieweur</option>
                                    @foreach($employees as $employee)
                                        <option value="{{ $employee->id }}" {{ old('employee_id', $interview->employee_id) == $employee->id ? 'selected' : '' }}>
                                            {{ $employee->prenom }} {{ $employee->nom }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('employee_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="scheduled_at" class="form-label">Date et heure <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                    <input type="datetime-local" class="form-control @error('scheduled_at') is-invalid @enderror"
                                        id="scheduled_at" name="scheduled_at"
                                        value="{{ old('scheduled_at', $interview->scheduled_at->format('Y-m-d\TH:i')) }}" required>
                                </div>
                                @error('scheduled_at')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="location" class="form-label">Lieu</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                                    <input type="text" class="form-control @error('location') is-invalid @enderror"
                                        id="location" name="location" value="{{ old('location', $interview->location) }}">
                                </div>
                                @error('location')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Bureau, Salle de réunion ou lien de visioconférence</div>
                            </div>

                            <div class="mb-3">
                                <label for="type" class="form-label">Type d'entretien <span class="text-danger">*</span></label>
                                <select class="form-select @error('type') is-invalid @enderror"
                                    id="type" name="type" required>
                                    <option value="" disabled>Sélectionnez un type</option>
                                    <option value="first" {{ old('type', $interview->type) == 'first' ? 'selected' : '' }}>Premier entretien</option>
                                    <option value="technical" {{ old('type', $interview->type) == 'technical' ? 'selected' : '' }}>Entretien technique</option>
                                    <option value="final" {{ old('type', $interview->type) == 'final' ? 'selected' : '' }}>Entretien final</option>
                                    <option value="other" {{ old('type', $interview->type) == 'other' ? 'selected' : '' }}>Autre</option>
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="status" class="form-label">Statut <span class="text-danger">*</span></label>
                                <select class="form-select @error('status') is-invalid @enderror"
                                    id="status" name="status" required>
                                    <option value="scheduled" {{ old('status', $interview->status) == 'scheduled' ? 'selected' : '' }}>Programmé</option>
                                    <option value="completed" {{ old('status', $interview->status) == 'completed' ? 'selected' : '' }}>Terminé</option>
                                    <option value="cancelled" {{ old('status', $interview->status) == 'cancelled' ? 'selected' : '' }}>Annulé</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Évaluation (visible seulement si l'entretien est terminé) -->
                    <div id="evaluationSection" class="border-top mt-4 pt-4 {{ $interview->status == 'completed' ? '' : 'd-none' }}">
                        <h2 class="h5 fw-semibold mb-3">Évaluation du Candidat</h2>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="skills_rating" class="form-label">Notation des compétences techniques</label>
                                <div class="rating-stars">
                                    <div class="d-flex">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="skills_rating"
                                                    id="skillsRating{{ $i }}" value="{{ $i }}"
                                                    {{ old('skills_rating', $interview->skills_rating) == $i ? 'checked' : '' }}>
                                                <label class="form-check-label" for="skillsRating{{ $i }}">
                                                    <i class="fas fa-star"></i> {{ $i }}
                                                </label>
                                            </div>
                                        @endfor
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="cultural_fit_rating" class="form-label">Adéquation culturelle</label>
                                <div class="rating-stars">
                                    <div class="d-flex">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="cultural_fit_rating"
                                                    id="culturalRating{{ $i }}" value="{{ $i }}"
                                                    {{ old('cultural_fit_rating', $interview->cultural_fit_rating) == $i ? 'checked' : '' }}>
                                                <label class="form-check-label" for="culturalRating{{ $i }}">
                                                    <i class="fas fa-star"></i> {{ $i }}
                                                </label>
                                            </div>
                                        @endfor
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="evaluation" class="form-label">Commentaires d'évaluation</label>
                            <textarea class="form-control @error('evaluation') is-invalid @enderror"
                                id="evaluation" name="evaluation" rows="4">{{ old('evaluation', $interview->evaluation) }}</textarea>
                            @error('evaluation')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="recommendation" class="form-label">Recommandation</label>
                            <select class="form-select @error('recommendation') is-invalid @enderror"
                                id="recommendation" name="recommendation">
                                <option value="" {{ old('recommendation', $interview->recommendation) == '' ? 'selected' : '' }}>Sélectionnez une recommandation</option>
                                <option value="hire" {{ old('recommendation', $interview->recommendation) == 'hire' ? 'selected' : '' }}>Recommandé pour embauche</option>
                                <option value="consider" {{ old('recommendation', $interview->recommendation) == 'consider' ? 'selected' : '' }}>À considérer</option>
                                <option value="reject" {{ old('recommendation', $interview->recommendation) == 'reject' ? 'selected' : '' }}>Non recommandé</option>
                            </select>
                            @error('recommendation')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea class="form-control @error('notes') is-invalid @enderror"
                            id="notes" name="notes" rows="4">{{ old('notes', $interview->notes) }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="border-top pt-4 mt-4 d-flex justify-content-between">
                        <form action="{{ route('interviews.destroy', $interview) }}" method="POST" class="d-inline me-auto" id="deleteForm">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn btn-outline-danger" onclick="confirmDelete()">
                                <i class="fas fa-trash me-2"></i> Supprimer
                            </button>
                        </form>

                        <div>
                            <a href="{{ route('interviews.index') }}" class="btn btn-outline-secondary me-2">Annuler</a>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save me-2"></i> Mettre à jour
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

@push('scripts')
<script>
    // Gestion de l'affichage de la section d'évaluation en fonction du statut
    document.addEventListener('DOMContentLoaded', function() {
        const statusSelect = document.getElementById('status');
        const evaluationSection = document.getElementById('evaluationSection');

        statusSelect.addEventListener('change', function() {
            if (statusSelect.value === 'completed') {
                evaluationSection.classList.remove('d-none');
            } else {
                evaluationSection.classList.add('d-none');
            }
        });

        // Fonction de confirmation de suppression
        window.confirmDelete = function() {
            if (confirm('Êtes-vous sûr de vouloir supprimer cet entretien ? Cette action est irréversible.')) {
                document.getElementById('deleteForm').submit();
            }
        };

        // Validation du formulaire
        const form = document.querySelector('form');
        form.addEventListener('submit', function(event) {
            let isValid = true;

            // Validation du formulaire (vous pouvez développer selon vos besoins)
            const requiredFields = form.querySelectorAll('[required]');
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.classList.add('is-invalid');
                    isValid = false;
                } else {
                    field.classList.remove('is-invalid');
                }
            });

            // Email validation
            const emailField = document.getElementById('candidate_email');
            if (emailField.value && !validateEmail(emailField.value)) {
                emailField.classList.add('is-invalid');
                isValid = false;
            }

            if (!isValid) {
                event.preventDefault();
            }
        });

        // Fonction de validation d'email
        function validateEmail(email) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        }
    });
</script>
@endpush
@endsection
