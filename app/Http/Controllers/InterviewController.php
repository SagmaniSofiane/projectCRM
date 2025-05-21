<?php

namespace App\Http\Controllers;

use App\Models\Interview;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InterviewController extends Controller
{
    /**
     * Affiche la liste des entretiens.
     */
    public function index()
    {
        $interviews = Interview::with('employee')->latest()->paginate(10);

        $scheduledCount = Interview::where('status', 'scheduled')->count();
        $completedCount = Interview::where('status', 'completed')->count();

        $totalCompleted = Interview::where('status', 'completed')
            ->whereDate('scheduled_at', '>=', now()->startOfQuarter())
            ->whereDate('scheduled_at', '<=', now()->endOfQuarter())
            ->count();

        // Calculer le taux de recrutement (sans utiliser de colonne 'decision' qui n'existe pas)
        // On utilise simplement le nombre d'entretiens complétés pour cette démonstration
        $recruitmentSuccess = $totalCompleted; // Ou utilisez une autre logique selon votre besoin réel

        $recruitmentRate = $totalCompleted > 0
            ? round(($recruitmentSuccess / $totalCompleted) * 100)
            : 0;

        // Statistiques par poste
        $positionStats = Interview::select('position', DB::raw('count(*) as count'))
            ->groupBy('position')
            ->orderBy('count', 'desc')
            ->limit(5)
            ->get();

        // Statistiques par statut
        $statusStats = [
            'scheduled' => Interview::where('status', 'scheduled')->count(),
            'completed' => Interview::where('status', 'completed')->count(),
            'cancelled' => Interview::where('status', 'cancelled')->count(),
        ];

        $employees = Employee::orderBy('prenom')->get(); // Utilisation de 'prenom' au lieu de 'name'
        $positions = Interview::select('position')->distinct()->pluck('position');

        return view('interviews.index', compact(
            'interviews',
            'scheduledCount',
            'completedCount',
            'recruitmentRate',
            'positionStats',
            'statusStats',
            'employees',
            'positions'
        ));
    }

    /**
     * Affiche le formulaire de création d'un entretien.
     */
    public function create()
    {
        $employees = Employee::orderBy('prenom')->get(); // Utilisation de 'prenom' au lieu de 'name'
        return view('interviews.create', compact('employees'));
    }

    /**
     * Stocke un nouvel entretien.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'candidate_prenom' => 'required|string|max:255',
            'candidate_nom' => 'required|string|max:255',
            'candidate_email' => 'nullable|email|max:255',
            'candidate_phone' => 'nullable|string|max:20',
            'position' => 'required|string|max:255',
            'employee_id' => 'required|exists:employees,id',
            'department_id' => 'required|exists:departments,id',
            'scheduled_at' => 'required|date',
            'status' => 'required|in:scheduled,completed,cancelled',
            'notes' => 'nullable|string',
            'rating' => 'nullable|integer|min:1|max:5',
            'decision' => 'nullable|in:pending,accepted,rejected',
        ]);

        Interview::create($validated);

        return redirect()->route('interviews.index')
            ->with('success', 'Entretien créé avec succès.');
    }

    /**
     * Affiche les détails d'un entretien.
     */
    public function show(Interview $interview)
    {
        return view('interviews.show', compact('interview'));
    }

    /**
     * Affiche le formulaire de modification d'un entretien.
     */
    public function edit(Interview $interview)
    {
        $employees = Employee::orderBy('prenom')->get(); // Utilisation de 'prenom' au lieu de 'name'
        return view('interviews.edit', compact('interview', 'employees'));
    }

    /**
     * Met à jour un entretien.
     */
    public function update(Request $request, Interview $interview)
    {
        $validated = $request->validate([
            'candidate_prenom' => 'required|string|max:255',
            'candidate_nom' => 'required|string|max:255',
            'candidate_email' => 'nullable|email|max:255',
            'candidate_phone' => 'nullable|string|max:20',
            'position' => 'required|string|max:255',
            'employee_id' => 'required|exists:employees,id',
            'department_id' => 'required|exists:departments,id',
            'scheduled_at' => 'required|date',
            'status' => 'required|in:scheduled,completed,cancelled',
            'notes' => 'nullable|string',
            'rating' => 'nullable|integer|min:1|max:5',
            'decision' => 'nullable|in:pending,accepted,rejected',
        ]);

        $interview->update($validated);

        return redirect()->route('interviews.index')
            ->with('success', 'Entretien mis à jour avec succès.');
    }

    /**
     * Supprime un entretien.
     */
    public function destroy(Interview $interview)
    {
        $interview->delete();

        return redirect()->route('interviews.index')
            ->with('success', 'Entretien supprimé avec succès.');
    }
}
