@extends('layouts.app')

@section('title', 'Ajouter un employé')

@section('content')
<div class="container">
    <h1 class="mb-4">Ajouter un nouvel employé</h1>

    <!-- Afficher les erreurs de validation -->
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
<form action="{{ route('employees.store') }}" method="POST">
    @csrf
    <div class="row mb-3">
        <div class="col">
            <label for="prenom" class="form-label">Prénom</label>
            <input type="text" name="prenom" id="prenom" class="form-control" value="{{ old('prenom') }}" required>
        </div>
        <div class="col">
            <label for="nom" class="form-label">Nom</label>
            <input type="text" name="nom" id="nom" class="form-control" value="{{ old('nom') }}" required>
        </div>
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Adresse Email</label>
        <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required>
    </div>

    <div class="row mb-3">
        <div class="col">
            <label for="age" class="form-label">Âge</label>
            <input type="number" name="age" id="age" class="form-control" value="{{ old('age') }}" required>
        </div>
        <div class="col">
            <label for="phone" class="form-label">Téléphone</label>
            <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone') }}" required>
        </div>
    </div>

    <div class="mb-3">
        <label for="address" class="form-label">Adresse</label>
        <input type="text" name="address" id="address" class="form-control" value="{{ old('address') }}" required>
    </div>

    <div class="mb-3">
        <label for="cin" class="form-label">CIN</label>
        <input type="text" name="cin" id="cin" class="form-control" value="{{ old('cin') }}" required>
    </div>

    <div class="mb-3">
        <label for="date_embauche" class="form-label">Date d'embauche</label>
<input type="date" name="date_embauche" id="date_embauche" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="position" class="form-label">Poste</label>
        <input type="text" name="position" id="position" class="form-control" value="{{ old('position') }}" required>
    </div>

    <div class="mb-3">
        <label for="department_id" class="form-label">Département</label>
        <select name="department_id" id="department_id" class="form-control" required>
            <option value="">-- Sélectionner un département --</option>
            @foreach($departments as $department)
                <option value="{{ $department->id }}" {{ old('department_id') == $department->id ? 'selected' : '' }}>
                    {{ $department->name }}
                </option>
            @endforeach
        </select>
    </div>

    <

        <button type="submit" class="btn btn-success">Enregistrer</button>
        <a href="{{ route('employees.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection
