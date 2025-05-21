@extends('layouts.app')

@section('title', 'Créer un emploi')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Créer un nouvel emploi</h1>
        <a href="{{ route('jobs.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-1"></i> Retour à la liste
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('jobs.store') }}" method="POST">
                @csrf

                <div class="row">
                    <div class="col-md-6">
                        <!-- Titre de l'emploi -->
                        <div class="form-group mb-3">
                            <label for="title" class="form-label">Titre de l'emploi <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title') }}" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <!-- Département -->
                        <div class="form-group mb-3">
                            <label for="department_id" class="form-label">Département <span class="text-danger">*</span></label>
                            <select class="form-select @error('department_id') is-invalid @enderror" id="department_id" name="department_id" required>
                                <option value="">Sélectionner un département</option>
                                @foreach($departments as $id => $name)
                                    <option value="{{ $id }}" {{ old('department_id') == $id ? 'selected' : '' }}>{{ $name }}</option>
                                @endforeach
                            </select>
                            @error('department_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <!-- Lieu -->
                        <div class="form-group mb-3">
                            <label for="location" class="form-label">Lieu <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('location') is-invalid @enderror" id="location" name="location" value="{{ old('location') }}" required>
                            @error('location')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <!-- Fourchette de salaire -->
                        <div class="form-group mb-3">
                            <label for="salary_range" class="form-label">Fourchette de salaire</label>
                            <input type="text" class="form-control @error('salary_range') is-invalid @enderror" id="salary_range" name="salary_range" value="{{ old('salary_range') }}" placeholder="Ex: 35 000 € - 45 000 € par an">
                            @error('salary_range')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <!-- Date d'expiration -->
                        <div class="form-group mb-3">
                            <label for="expires_at" class="form-label">Date d'expiration</label>
                            <input type="date" class="form-control @error('expires_at') is-invalid @enderror" id="expires_at" name="expires_at" value="{{ old('expires_at') }}">
                            @error('expires_at')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <!-- Statut -->
                        <div class="form-group mb-3">
                            <div class="form-check mt-4">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', 1) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    Actif (visible pour les candidats)
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Description de l'emploi -->
                <div class="form-group mb-3">
                    <label for="description" class="form-label">Description de l'emploi <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="5" required>{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="form-text text-muted">Décrivez les responsabilités, le contexte et les objectifs du poste.</small>
                </div>

                <!-- Exigences -->
                <div class="form-group mb-3">
                    <label for="requirements" class="form-label">Exigences / Qualifications <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('requirements') is-invalid @enderror" id="requirements" name="requirements" rows="5" required>{{ old('requirements') }}</textarea>
                    @error('requirements')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="form-text text-muted">Listez les compétences, diplômes et expériences nécessaires pour ce poste.</small>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <button type="reset" class="btn btn-light me-2">Réinitialiser</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-1"></i> Enregistrer l'emploi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Vous pouvez ajouter ici du JavaScript pour améliorer le formulaire
    // Par exemple, intégrer un éditeur de texte riche pour la description
    document.addEventListener('DOMContentLoaded', function() {
        // Code JavaScript à exécuter quand la page est chargée
    });
</script>
@endpush
