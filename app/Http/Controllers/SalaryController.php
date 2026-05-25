<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Salary;
use App\Models\Employee;
use App\Models\Department;
class SalaryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    $query = Salary::with('employee.department');

    // (optionnel) Filtrage selon les champs (si tu veux garder les filtres actifs)
    if ($request->filled('employee')) {
        $query->whereHas('employee', function ($q) use ($request) {
            $q->where('nom', 'like', '%' . $request->employee . '%');
        });
    }

    if ($request->filled('department')) {
        $query->whereHas('employee.department', function ($q) use ($request) {
            $q->where('id', $request->department);
        });
    }

    $salaries = $query->get();

    // Calculs
    $averageSalary = $salaries->avg('amount');
    $maxSalary = $salaries->max('amount');
    $minSalary = $salaries->min('amount');

    return view('salaries.index', compact('salaries', 'averageSalary', 'maxSalary', 'minSalary'));
}


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */public function edit($id)
{
    // Récupérer le salaire à modifier
    $salary = Salary::findOrFail($id);

    // Récupérer tous les employés pour le select
    $employees = Employee::with('department')->orderBy('nom')->get();

    return view('salaries.edit', compact('salary', 'employees'));
}



   /**
 * Update the specified resource in storage.
 */
public function update(Request $request, string $id)
{
    // Valider les données reçues
    $validatedData = $request->validate([
        'employee_id' => 'required|exists:employees,id',
        'amount' => 'required|numeric|min:0',
        'effective_date' => 'required|date',
        'notes' => 'nullable|string|max:500',
        'reason' => 'nullable|string|max:50',
    ]);

    // Récupérer le salaire à modifier
    $salary = Salary::findOrFail($id);

    // Mettre à jour les données
    $salary->employee_id = $validatedData['employee_id'];
    $salary->amount = $validatedData['amount'];
    $salary->effective_date = $validatedData['effective_date'];
    $salary->notes = $validatedData['notes'] ?? null;
    $salary->reason = $validatedData['reason'] ?? null;

    // Sauvegarder les modifications
    $salary->save();

    // Rediriger avec un message de succès
    return redirect()->route('salaries.index')
        ->with('success', 'Le salaire a été modifié avec succès.');
}
/**
 * Affiche le formulaire de création d'un nouveau salaire.
 *
 * @return \Illuminate\Http\Response
 */
public function create()
{
    // Récupérer tous les employés pour le select, avec chargement explicite de la relation department
    $employees = Employee::with('department')->orderBy('nom')->get();

    return view('salaries.create', compact('employees'));
}

/**
 * Enregistre un nouveau salaire dans la base de données.
 *
 * @param  \Illuminate\Http\Request  $request
 * @return \Illuminate\Http\Response
 */
public function store(Request $request)
{
    // Valider les données reçues
    $validatedData = $request->validate([
        'employee_id' => 'required|exists:employees,id',
        'amount' => 'required|numeric|min:0',
        'effective_date' => 'required|date',
        'notes' => 'nullable|string|max:500',
        'reason' => 'nullable|string|max:50',
    ]);

    // Créer le nouveau salaire
    $salary = new Salary();
    $salary->employee_id = $validatedData['employee_id'];
    $salary->amount = $validatedData['amount'];
    $salary->effective_date = $validatedData['effective_date'];
    $salary->notes = $validatedData['notes'] ?? null;
    $salary->reason = $validatedData['reason'] ?? null;

    // Sauvegarder le nouveau salaire
    $salary->save();

    // Rediriger avec un message de succès
    return redirect()->route('salaries.index')
        ->with('success', 'Le salaire a été ajouté avec succès.');
}


}
?>
