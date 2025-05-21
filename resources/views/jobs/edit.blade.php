@extends('layouts.app')

@section('title', 'Modifier l\'offre d\'emploi')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1>Modifier l'offre d'emploi</h1>
                <a href="{{ route('jobs.show', $job->id) }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left mr-2"></i> Retour aux détails
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Formulaire de modification</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('jobs.update', $job->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <!-- Informations générales -->
                            <div class="col-md-6">
                                <h5 class="border-bottom pb-2 mb-4">Informations générales</h5>

                                <div class="form-group">
                                    <label for="title">Titre du poste <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $job->title) }}" required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="department_id">Département <span class="text-danger">*</span></label>
                                    <select class="form-control @error('department_id') is-invalid @enderror" id="department_id" name="department_id" required>
                                        <option value="">Sélectionner un département</option>
                                       
                                    </select>
                                    @error('department_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="location">Localisation <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('location') is-invalid @enderror" id="location" name="location" value="{{ old('location', $job->location) }}" required>
                                    @error('location')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="contract_type">Type de contrat <span class="text-danger">*</span></label>
                                    <select class="form-control @error('contract_type') is-invalid @enderror" id="contract_type" name="contract_type" required>
                                        <option value="">Sélectionner un type de contrat</option>
                                        <option value="CDI" {{ old('contract_type', $job->contract_type) == 'CDI' ? 'selected' : '' }}>CDI</option>
                                        <option value="CDD" {{ old('contract_type', $job->contract_type) == 'CDD' ? 'selected' : '' }}>CDD</option>
                                        <option value="Stage" {{ old('contract_type', $job->contract_type) == 'Stage' ? 'selected' : '' }}>Stage</option>
                                        <option value="Alternance" {{ old('contract_type', $job->contract_type) == 'Alternance' ? 'selected' : '' }}>Alternance</option>
                                        <option value="Freelance" {{ old('contract_type', $job->contract_type) == 'Freelance' ? 'selected' : '' }}>Freelance</option>
                                    </select>
                                    @error('contract_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="salary_range">Fourchette de salaire</label>
                                    <input type="text" class="form-control @error('salary_range') is-invalid @enderror" id="salary_range" name="salary_range" value="{{ old('salary_range', $job->salary_range) }}">
                                    @error('salary_range')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="published_at">Date de publication</label>
                                        <input type="date" class="form-control @error('published_at') is-invalid @enderror" id="published_at" name="published_at" value="{{ old('published_at', $job->published_at ? $job->published_at->format('Y-m-d') : '') }}">
                                        @error('published_at')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="deadline">Date limite de candidature</label>
                                        <input type="date" class="form-control @error('deadline') is-invalid @enderror" id="deadline" name="deadline" value="{{ old('deadline', $job->deadline ? $job->deadline->format('Y-m-d') : '') }}">
                                        @error('deadline')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" {{ old('is_active', $job->is_active) ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="is_active">Offre active</label>
                                    </div>
                                </div>
                            </div>

                            <!-- Description et exigences -->
                            <div class="col-md-6">
                                <h5 class="border-bottom pb-2 mb-4">Description et exigences</h5>

                                <div class="form-group">
                                    <label for="description">Description du poste <span class="text-danger">*</span></label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="5" required>{{ old('description', $job->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="responsibilities">Responsabilités <span class="text-danger">*</span></label>
                                    <textarea class="form-control @error('responsibilities') is-invalid @enderror" id="responsibilities" name="responsibilities" rows="5" required>{{ old('responsibilities', $job->responsibilities) }}</textarea>
                                    @error('responsibilities')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="requirements">Qualifications requises <span class="text-danger">*</span></label>
                                    <textarea class="form-control @error('requirements') is-invalid @enderror" id="requirements" name="requirements" rows="5" required>{{ old('requirements', $job->requirements) }}</textarea>
                                    @error('requirements')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="benefits">Avantages</label>
                                    <textarea class="form-control @error('benefits') is-invalid @enderror" id="benefits" name="benefits" rows="3">{{ old('benefits', $job->benefits) }}</textarea>
                                    @error('benefits')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-12 text-center">
                                <button type="submit" class="btn btn-primary px-5">
                                    <i class="fas fa-save mr-2"></i> Enregistrer les modifications
                                </button>
                                <a href="{{ route('jobs.show', $job->id) }}" class="btn btn-secondary px-5 ml-2">Annuler</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Script pour ajouter des validations côté client ou améliorer l'interface utilisateur
    $(document).ready(function() {
        // Vérification de la date limite par rapport à la date de publication
        $('#published_at, #deadline').change(function() {
            const publishedDate = new Date($('#published_at').val());
            const deadlineDate = new Date($('#deadline').val());

            if (publishedDate && deadlineDate && deadlineDate < publishedDate) {
                alert('La date limite de candidature ne peut pas être antérieure à la date de publication.');
                $('#deadline').val('');
            }
        });
    });
</script>
@endsection
