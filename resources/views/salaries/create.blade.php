@extends('layouts.app')

@section('title', 'Ajouter un salaire')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1>Ajouter un salaire</h1>
                <a href="{{ route('salaries.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Retour à la liste
                </a>
            </div>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="card-title mb-0">
                <i class="fas fa-plus me-2"></i>Informations du nouveau salaire
            </h5>
        </div>
        <div class="card-body">
            <form action="{{ route('salaries.store') }}" method="POST">
                @csrf

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="employee_id" class="form-label">Employé</label>
                        <select name="employee_id" id="employee_id" class="form-select" required>
                            <option value="">Sélectionner un employé</option>
                            @foreach($employees as $employee)
                                <option value="{{ $employee->id }}" {{ old('employee_id') == $employee->id ? 'selected' : '' }}>
                                    {{ $employee->nom }} {{ $employee->department ? '('.$employee->department->name.')' : '(Sans département)' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="amount" class="form-label">Montant (DH)</label>
                        <div class="input-group">
                            <input type="number" step="0.01" name="amount" id="amount" class="form-control" value="{{ old('amount') }}" required>
                            <span class="input-group-text">DH</span>
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="effective_date" class="form-label">Date d'effet</label>
                        <input type="date" name="effective_date" id="effective_date" class="form-control" value="{{ old('effective_date', date('Y-m-d')) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea name="notes" id="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-12">
                        <label for="reason" class="form-label">Raison</label>
                        <select name="reason" id="reason" class="form-select">
                            <option value="">Sélectionner une raison</option>
                            <option value="initial" {{ old('reason') == 'initial' ? 'selected' : '' }}>Salaire initial</option>
                            <option value="promotion" {{ old('reason') == 'promotion' ? 'selected' : '' }}>Promotion</option>
                            <option value="annual_increase" {{ old('reason') == 'annual_increase' ? 'selected' : '' }}>Augmentation annuelle</option>
                            <option value="performance" {{ old('reason') == 'performance' ? 'selected' : '' }}>Performance</option>
                            <option value="adjustment" {{ old('reason') == 'adjustment' ? 'selected' : '' }}>Ajustement</option>
                            <option value="other" {{ old('reason') == 'other' ? 'selected' : '' }}>Autre</option>
                        </select>
                    </div>
                </div>

                <div class="card bg-light mb-3">
                    <div class="card-body">
                        <p class="card-text">
                            <i class="fas fa-info-circle text-primary me-2"></i>
                            L'ajout d'un nouveau salaire créera une entrée dans l'historique des salaires de l'employé.
                        </p>
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('salaries.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times"></i> Annuler
                    </a>
                    <div>
                        <button type="reset" class="btn btn-outline-danger me-2">
                            <i class="fas fa-undo"></i> Réinitialiser
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Enregistrer
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
