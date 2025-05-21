<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Salary;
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
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Supprime un employé spécifique.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $salarie = Salary::findOrFail($id);
        $salarie->delete();
        return redirect()->route('salaries.index')->with('success', 'salarie supprimé avec succès');







    }
    public function export()
{
    // Exemple simple : exporter en CSV
    $salaries = Salary::with('employee.department')->get();

    $csvFileName = 'salaries_export.csv';
    $headers = [
        "Content-type" => "text/csv",
        "Content-Disposition" => "attachment; filename=$csvFileName",
        "Pragma" => "no-cache",
        "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
        "Expires" => "0"
    ];

    $callback = function() use ($salaries) {
        $file = fopen('php://output', 'w');
        fputcsv($file, ['Employé', 'Département', 'Montant (€)', 'Date']);

        foreach ($salaries as $salary) {
            fputcsv($file, [
                $salary->employee->full_name,
                $salary->employee->department->name,
                $salary->amount,
                $salary->effective_date,
            ]);
        }

        fclose($file);
    };

    return response()->stream($callback, 200, $headers);
}



}
