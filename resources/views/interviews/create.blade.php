@extends('layouts.app')

@section('title', 'Nouvel Entretien')

@section('content')
<main class="bg-light min-vh-100 py-5">
    <div class="container">
        <!-- En-tête -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="fw-bold text-dark">Nouvel Entretien</h1>
            <a href="{{ route('interviews.index') }}" class="btn btn-outline-secondary d-flex align-items-center">
                <i class="fas fa-arrow-left me-2"></i> Retour à la liste
            </a>
        </div>

        <!-- Formulaire de création -->
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('interviews.store') }}" method="POST">
                    @csrf

                    @if ($errors->any())
                    <div class="alert alert-danger mb-4">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <div class="row">
                        <!-- Informations sur le candidat -->
                        <div class="col-md-6">
                            <h2 class="h5 fw-semibold mb-3">Informations du Candidat</h2>

                            <div class="mb-3">
                                <label for="candidate_name" class="form-label">Nom complet du candidat <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('candidate_name') is-invalid @enderror"
                                    id="candidate_name" name="candidate_name" value="{{ old('candidate_name') }}" required>
                                @error('candidate_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="candidate_email" class="form-label">Email du candidat <span class="text-danger">*</span></label>
                                <input type="email" class="form-control @error('candidate_email') is-invalid @enderror"
                                    id="candidate_email" name="candidate_email" value="{{ old('candidate_email') }}" required>
                                @error('candidate_email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="candidate_phone" class="form-label">Téléphone du candidat</label>
                                <input type="tel" class="form-control @error('candidate_phone') is-invalid @enderror"
                                    id="candidate_phone" name="candidate_phone" value="{{ old('candidate_phone') }}">
                                @error('candidate_phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="position" class="form-label">Poste <span class="text-danger">*</span></label>
                                <select class="form-select @error('position') is-invalid @enderror"
                                    id="position" name="position" required>
                                   

                                </select>
                                @error('position')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="cv_url" class="form-label">Lien vers le CV</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-link"></i></span>
                                    <input type="url" class="form-control @error('cv_url') is-invalid @enderror"
                                        id="cv_url" name="cv_url" value="{{ old('cv_url') }}">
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
                                    <option value="" selected disabled>Sélectionnez un intervieweur</option>
                                    @foreach($employees as $employee)
                                        <option value="{{ $employee->id }}" {{ old('employee_id') == $employee->id ? 'selected' : '' }}>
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
                                        id="scheduled_at" name="scheduled_at" value="{{ old('scheduled_at') }}" required>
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
                                        id="location" name="location" value="{{ old('location') }}">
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
                                    <option value="" selected disabled>Sélectionnez un type</option>
                                    <option value="first" {{ old('type') == 'first' ? 'selected' : '' }}>Premier entretien</option>
                                    <option value="technical" {{ old('type') == 'technical' ? 'selected' : '' }}>Entretien technique</option>
                                    <option value="final" {{ old('type') == 'final' ? 'selected' : '' }}>Entretien final</option>
                                    <option value="other" {{ old('type') == 'other' ? 'selected' : '' }}>Autre</option>
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="status" class="form-label">Statut <span class="text-danger">*</span></label>
                                <select class="form-select @error('status') is-invalid @enderror"
                                    id="status" name="status" required>
                                    <option value="scheduled" {{ old('status') == 'scheduled' ? 'selected' : '' }}>Programmé</option>
                                    <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Terminé</option>
                                    <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>Annulé</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes préliminaires</label>
                        <textarea class="form-control @error('notes') is-invalid @enderror"
                            id="notes" name="notes" rows="4">{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Informations supplémentaires à prendre en compte pour cet entretien</div>
                    </div>

                    <div class="border-top pt-4 mt-4 d-flex justify-content-end">
                        <a href="{{ route('interviews.index') }}" class="btn btn-outline-secondary me-2">Annuler</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i> Enregistrer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

@push('scripts')
<script>
    // Validation côté client
    document.addEventListener('DOMContentLoaded', function() {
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
