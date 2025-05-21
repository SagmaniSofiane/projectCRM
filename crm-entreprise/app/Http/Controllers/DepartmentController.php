<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $departments = Department::paginate(9); // ou ->get()

        return view('departments.index', compact('departments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('departments.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:departments',
            'description' => 'nullable|string',
            'manager_id' => 'nullable|exists:employees,id',
            'location' => 'nullable|string|max:255',
        ]);

        Department::create($request->all());

        return redirect()->route('departments.index')
                        ->with('success', 'Département créé avec succès');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $department = Department::findOrFail($id);
        // Si vous avez une relation avec les employés
        $employees = $department->employees; // Supposons que vous avez une relation employees() définie dans le modèle

        return view('departments.show', compact('department', 'employees'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $department = Department::findOrFail($id);

        return view('departments.edit', compact('department'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:departments,name,'.$id,
            'description' => 'nullable|string',
            'manager_id' => 'nullable|exists:employees,id',
            'location' => 'nullable|string|max:255',
        ]);

        $department = Department::findOrFail($id);
        $department->update($request->all());

        return redirect()->route('departments.index')
                        ->with('success', 'Département mis à jour avec succès');
    }

   /**
     * Supprime un employé spécifique.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(string $id)
    {
        $department = Department::findOrFail($id);
        $department->delete();

        return redirect()->route('departments.index')

        ->with('success', 'Département supprimé avec succès');
    }
    /**
     * Affiche le formulaire de recherche.
     *
     * @return \Illuminate\Http\Response
     */
    public function search()
    {
        return view('departments.search');
    }
    /**
     * Effectue la recherche dans les départements.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function searchResults(Request $request)
    {
        $request->validate([
            'query' => 'required|string|max:255',
        ]);

        $query = $request->input('query');

        $departments = Department::where('name', 'LIKE', "%{$query}%")
            ->orWhere('description', 'LIKE', "%{$query}%")
            ->paginate(9);

        return view('departments.search_results', compact('departments'));
    }
    /**
     * Affiche le formulaire de filtrage.
     *
     * @return \Illuminate\Http\Response
     */
    public function filter()
    {
        return view('departments.filter');
    }
    /**
     * Effectue le filtrage dans les départements.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function filterResults(Request $request)
    {
        $request->validate([
            'location' => 'nullable|string|max:255',
            'manager_id' => 'nullable|exists:employees,id',
        ]);

        $query = Department::query();

        if ($request->filled('location')) {
            $query->where('location', $request->input('location'));
        }

        if ($request->filled('manager_id')) {
            $query->where('manager_id', $request->input('manager_id'));
        }

        $departments = $query->paginate(9);

        return view('departments.filter_results', compact('departments'));
    }
    /**
     * Affiche le formulaire de tri.
     *
     * @return \Illuminate\Http\Response
     */
    public function sort()
    {
        return view('departments.sort');
    }
    /**
     * Effectue le tri dans les départements.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function sortResults(Request $request)
    {
        $request->validate([
            'sort_by' => 'required|in:name,created_at',
            'sort_order' => 'required|in:asc,desc',
        ]);

        $departments = Department::orderBy($request->input('sort_by'), $request->input('sort_order'))->paginate(9);

        return view('departments.sort_results', compact('departments'));
    }
    /**
     * Affiche le formulaire de pagination.
     *
     * @return \Illuminate\Http\Response
     */
    public function paginate()
    {
        return view('departments.paginate');
    }
    /**
     * Effectue la pagination dans les départements.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function paginateResults(Request $request)
    {
        $request->validate([
            'per_page' => 'required|integer|min:1|max:100',
        ]);

        $departments = Department::paginate($request->input('per_page'));

        return view('departments.paginate_results', compact('departments'));
    }
    /**
     * Affiche le formulaire de tri avancé.
     *
     * @return \Illuminate\Http\Response
     */
    public function advancedSort()
    {
        return view('departments.advanced_sort');
    }
    /**
     * Effectue le tri avancé dans les départements.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function advancedSortResults(Request $request)
    {
        $request->validate([
            'sort_by' => 'required|array',
            'sort_order' => 'required|array',
            'sort_by.*' => 'string|in:name,created_at',
            'sort_order.*' => 'string|in:asc,desc',
        ]);

        $departments = Department::orderBy($request->input('sort_by')[0], $request->input('sort_order')[0])
            ->orderBy($request->input('sort_by')[1], $request->input('sort_order')[1])
            ->paginate(9);

        return view('departments.advanced_sort_results', compact('departments'));
    }
    /**
     * Affiche le formulaire de recherche avancée.
     *
     * @return \Illuminate\Http\Response
     */
    public function advancedSearch()
    {
        return view('departments.advanced_search');
    }
    public function showDepartment($id)
    {
        $department = Department::findOrFail($id);
        return view('departments.show', compact('department'));
    }
    /**
     * Effectue la recherche avancée dans les départements.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function advancedSearchResults(Request $request)
    {
        $request->validate([
            'name' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:255',
            'manager_id' => 'nullable|exists:employees,id',
            'location' => 'nullable|string|max:255',
        ]);

        $query = Department::query();

        if ($request->filled('name')) {
            $query->where('name', 'LIKE', "%{$request->input('name')}%");
        }

        if ($request->filled('description')) {
            $query->where('description', 'LIKE', "%{$request->input('description')}%");
        }

        if ($request->filled('manager_id')) {
            $query->where('manager_id', $request->input('manager_id'));
        }

        if ($request->filled('location')) {
            $query->where('location', 'LIKE', "%{$request->input('location')}%");
        }

        $departments = $query->paginate(9);

        return view('departments.advanced_search_results', compact('departments'));
    }


}
