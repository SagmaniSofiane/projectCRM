<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\Application;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;



use Illuminate\Support\Facades\Auth;

class JobController extends Controller
{
    /**
     * Affiche la liste des emplois
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Récupération des données pour les indicateurs
        $totalJobs = Job::count();

        // Solution temporaire : ne pas filtrer par is_active tant que la colonne n'existe pas
        // $openJobs = Job::where('is_active', true)->count();
        $openJobs = $totalJobs; // Temporairement, considérer tous les emplois comme ouverts

        // Vérifier si les tables/colonnes existent avant de les utiliser
        $applications = 0;
        $pendingInterviews = 0;

        if (Schema::hasTable('applications')) {
            $applications = Application::count();
            if (Schema::hasColumn('applications', 'status')) {
                $pendingInterviews = Application::where('status', 'interview_scheduled')->count();
            }
        }

        // Récupération des emplois avec pagination
        $jobs = Job::orderBy('created_at', 'desc')
            ->paginate(10);

        return view('jobs.index', compact('jobs', 'totalJobs', 'openJobs', 'applications', 'pendingInterviews'));
    }

    /**
     * Affiche le formulaire de création d'emploi
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $departments = Department::pluck('name', 'id');
        return view('jobs.create', compact('departments'));
    }

    /**
     * Enregistre un nouvel emploi
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'department_id' => 'required|exists:departments,id',
            'is_active' => 'boolean',

            'description' => 'required|string',
            // Ne pas valider is_active tant que la colonne n'existe pas
            // 'is_active' => 'boolean',
            'location' => 'required|string|max:255',
            'salary_range' => 'nullable|string|max:100',
            'expires_at' => 'nullable|date|after:today',
        ]);

        $validated['created_by'] = Auth::id();
        $validated['published_at'] = now();

        Job::create($validated);

        return redirect()->route('jobs.index')
            ->with('success', 'Emploi créé avec succès');
    }

    /**
     * Affiche les détails d'un emploi
     *
     * @param  \App\Models\Job  $job
     * @return \Illuminate\Http\Response
     */
    public function show(Job $job)
    {
        return view('jobs.show', compact('job'));
    }

    /**
     * Affiche le formulaire d'édition d'un emploi
     *
     * @param  \App\Models\Job  $job
     * @return \Illuminate\Http\Response
     */
    public function edit(Job $job)
    {
        $departments = Department::pluck('name', 'id');
        return view('jobs.edit', compact('job', 'departments'));
    }

    /**
     * Met à jour un emploi
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Job  $job
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Job $job)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'department_id' => 'required|exists:departments,id',

            'description' => 'required|string',
            // Ne pas valider is_active tant que la colonne n'existe pas
            // 'is_active' => 'boolean',
            'location' => 'required|string|max:255',
            'salary_range' => 'nullable|string|max:100',
            'expires_at' => 'nullable|date|after:today',
        ]);

        $validated['updated_by'] = Auth::id();

        $job->update($validated);

        return redirect()->route('jobs.index')
            ->with('success', 'Emploi mis à jour avec succès');
    }

    /**
     * Supprime un emploi
     *
     * @param  \App\Models\Job  $job
     * @return \Illuminate\Http\Response
     */
    public function destroy(Job $job)
    {
        // Vérifier s'il y a des candidatures liées à cet emploi
        if (Schema::hasTable('applications') && $job->applications()->count() > 0) {
            return redirect()->route('jobs.index')
                ->with('error', 'Impossible de supprimer cet emploi car des candidatures y sont associées');
        }

        $job->delete();

        return redirect()->route('jobs.index')
            ->with('success', 'Emploi supprimé avec succès');
    }
}
