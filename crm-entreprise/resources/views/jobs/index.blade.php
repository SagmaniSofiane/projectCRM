{{-- @extends('layouts.app')

@section('title', 'Gestion des Emplois')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">Gestion des Emplois</h1>

    <!-- Indicateurs clés -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card card-dashboard border-primary mb-3">
                <div class="card-body text-center">
                    <i class="fas fa-briefcase fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Total des emplois</h5>
                    <h2 class="card-text">{{ $totalJobs }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-dashboard border-success mb-3">
                <div class="card-body text-center">
                    <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                    <h5 class="card-title">Emplois disponibles</h5>
                    <h2 class="card-text">{{ $openJobs }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-dashboard border-info mb-3">
                <div class="card-body text-center">
                    <i class="fas fa-user-tie fa-3x text-info mb-3"></i>
                    <h5 class="card-title">Candidatures reçues</h5>
                    <h2 class="card-text">{{ $applications }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-dashboard border-warning mb-3">
                <div class="card-body text-center">
                    <i class="fas fa-clock fa-3x text-warning mb-3"></i>
                    <h5 class="card-title">En attente d'entretien</h5>
                    <h2 class="card-text">{{ $pendingInterviews }}</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Bouton d'ajout d'emploi -->
    <div class="row mb-4">
        <div class="col-12">
            <a href="{{ route('jobs.create') }}" class="btn btn-primary">
                <i class="fas fa-plus-circle mr-2"></i> Ajouter un nouvel emploi
            </a>
        </div>
    </div>

    <!-- Liste des emplois -->
    <div class="card">
        <div class="card-header bg-light">
            <h5 class="mb-0">Liste des emplois</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="thead-light">
                        <tr>
                            <th>Titre</th>
                            <th>Département</th>
                            <th>Date de publication</th>
                            <th>Statut</th>
                            <th>Candidatures</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jobs as $job)
                        <tr>
                            <td>{{ $job->title }}</td>
                            <td>{{ $job->department }}</td>
                            <td>{{ optional($job->published_at)->format('d/m/Y') ?? 'Non publié' }}</td>

                            <td>
                                @if($job->is_active)
                                    <span class="badge badge-success">Actif</span>
                                @else
                                    <span class="badge badge-secondary">Inactif</span>
                                @endif
                            </td>
                            <td>{{ $job->applications_count }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('job.show', $job->id) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('job.edit', $job->id) }}" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('job.destroy', $job->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet emploi?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">Aucun emploi disponible</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $jobs->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
 --}}
 @extends('layouts.app')

 @section('title', 'Gestion des Emplois')

 @section('content')
 <div class="container-fluid">
     <h1 class="mb-4">Gestion des Emplois</h1>

     <!-- Indicateurs clés -->
     <div class="row mb-4">
         <div class="col-md-3">
             <div class="card card-dashboard border-primary mb-3">
                 <div class="card-body text-center">
                     <i class="fas fa-briefcase fa-3x text-primary mb-3"></i>
                     <h5 class="card-title">Total des emplois</h5>
                     <h2 class="card-text">{{ $totalJobs }}</h2>
                 </div>
             </div>
         </div>
         <div class="col-md-3">
             <div class="card card-dashboard border-success mb-3">
                 <div class="card-body text-center">
                     <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                     <h5 class="card-title">Emplois disponibles</h5>
                     <h2 class="card-text">{{ $openJobs }}</h2>
                 </div>
             </div>
         </div>
         <div class="col-md-3">
             <div class="card card-dashboard border-info mb-3">
                 <div class="card-body text-center">
                     <i class="fas fa-user-tie fa-3x text-info mb-3"></i>
                     <h5 class="card-title">Candidatures reçues</h5>
                     <h2 class="card-text">{{ $applications }}</h2>
                 </div>
             </div>
         </div>
         <div class="col-md-3">
             <div class="card card-dashboard border-warning mb-3">
                 <div class="card-body text-center">
                     <i class="fas fa-clock fa-3x text-warning mb-3"></i>
                     <h5 class="card-title">En attente d'entretien</h5>
                     <h2 class="card-text">{{ $pendingInterviews }}</h2>
                 </div>
             </div>
         </div>
     </div>

     <!-- Bouton d'ajout d'emploi -->
     <div class="row mb-4">
         <div class="col-12">
             <a href="{{ route('jobs.create') }}" class="btn btn-primary">
                 <i class="fas fa-plus-circle mr-2"></i> Ajouter un nouvel emploi
             </a>
         </div>
     </div>

     <!-- Liste des emplois -->
     <div class="card">
         <div class="card-header bg-light">
             <h5 class="mb-0">Liste des emplois</h5>
         </div>
         <div class="card-body">
             <div class="table-responsive">
                 <table class="table table-hover">
                     <thead class="thead-light">
                         <tr>
                             <th>Titre</th>
                             <th>Département</th>
                             <th>Date de publication</th>
                             <th>Statut</th>

                         </tr>
                     </thead>
                     <tbody>
                         @forelse($jobs as $job)
                         <tr>
                             <td>{{ $job->title }}</td>
                             <td>{{ $job->department->name }}</td>
                             <td>{{ optional($job->published_at)->format('d/m/Y') ?? 'Non publié' }}</td>
                             <td>
                                 @if($job->is_active)
                                     <span class="badge badge-success" style="color: black">Actif</span>
                                 @else
                                     <span class="badge badge-secondary" style="color: black">Inactif</span>
                                 @endif
                             </td>
                             <td>{{ $job->applications_count }}</td>
                             <td>
                                 <div class="btn-group" role="group">
                                     <a href="{{ route('jobs.show', $job->id) }}" class="btn btn-sm btn-info">
                                         <i class="fas fa-eye"></i> Voir
                                     </a>
                                     <a href="{{ route('jobs.edit', $job->id) }}" class="btn btn-sm btn-warning">
                                         <i class="fas fa-edit"></i>
                                     </a>
                                     <form action="{{ route('jobs.destroy', $job->id) }}" method="POST" class="d-inline">
                                         @csrf
                                         @method('DELETE')
                                         <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet emploi?')">
                                             <i class="fas fa-trash"></i>
                                         </button>
                                     </form>
                                 </div>
                             </td>
                         </tr>
                         @empty
                         <tr>
                             <td colspan="6" class="text-center">Aucun emploi disponible</td>
                         </tr>
                         @endforelse
                     </tbody>
                 </table>
             </div>

             <!-- Pagination -->
             <div class="d-flex justify-content-center mt-4">
                 {{ $jobs->links() }}
             </div>
         </div>
     </div>
 </div>
 @endsection
