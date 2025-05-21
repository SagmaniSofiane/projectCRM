<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Department;
use Illuminate\Support\Facades\Storage;


class EmployeeController extends Controller
{
    /**
     * Affiche la liste des employés.
     */
    public function index(Request $request)
    {
        $query = Employee::query();

        // Recherche par nom complet (prenom + nom)
        if ($request->filled('search')) {
            $query->whereRaw("CONCAT(prenom, ' ', nom) LIKE ?", ['%' . $request->search . '%']);
        }

        // Filtre par département
        if ($request->filled('department')) {
            $query->where('department_id', $request->department);
        }

        // Tri selon les champs
        if ($request->sort === 'name_asc') {
            $query->orderBy('prenom')->orderBy('nom');
        } elseif ($request->sort === 'name_desc') {
            $query->orderByDesc('prenom')->orderByDesc('nom');
        } elseif ($request->sort === 'date_asc') {
            $query->orderBy("date_'embauche", 'asc');
        } elseif ($request->sort === 'date_desc') {
            $query->orderBy("date_'embauche", 'desc');
        } else {
            // Tri par défaut
            $query->orderBy('prenom')->orderBy('nom');
        }

        $employees = $query->paginate(10);
        return view('employees.index', compact('employees'));
    }

    /**
     * Formulaire de création d'employé.
     */
    public function create()
    {
        $departments = Department::all();
        return view('employees.create', compact('departments'));
    }

    /**
     * Enregistre un nouvel employé.
     */
    public function store(Request $request)
    {
        $request->validate([
            'prenom'  => 'required|string|max:255',
            'nom'     => 'required|string|max:255',
            'email'   => 'required|email|unique:employees,email',
            'age'     => 'required|integer',
            'phone'   => 'required|string|max:15',
            'address' => 'required|string',
            'cin'     => 'required|string|unique:employees,cin',
            "date_'embauche" => 'required|date',
            'position' => 'required|string|max:255',
            'department_id' => 'required|exists:departments,id',
        ]);
        

        // Traitement de la photo de profil si elle existe
        if ($request->hasFile('profile_photo')) {
            $request->validate([
                'profile_photo' => 'image|mimes:jpeg,png,jpg|max:2048',
            ]);

            $path = $request->file('profile_photo')->store('profile_photos', 'public');
            $data = $request->all();
            $data['profile_photo'] = $path;
        } else {
            $data = $request->all();
        }

        Employee::create($data);
        return redirect()->route('employees.index')->with('success', 'Employé ajouté avec succès');
        
    }

    /**
     * Affiche les détails d'un employé spécifique.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $employee = Employee::with('department')->findOrFail($id);
        return view('employees.show', compact('employee'));
    }

    /**
     * Formulaire de modification d'un employé spécifique.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $employee = Employee::findOrFail($id);
        // Vérification si l'employé existe
        if (!$employee) {
            return redirect()->route('employees.index')->with('error', 'Employé non trouvé');
        }


        // Récupération de tous les départements
        $departments = Department::all();
        return view('employees.edit', compact('employee', 'departments'));

    }



       /**
 * Mettre à jour l'employé spécifié dans la base de données
 *
 * @param  \Illuminate\Http\Request  $request
 * @param  int  $id
 * @return \Illuminate\Http\Response
 */
public function update(Request $request, $id)
{
    try {
        // Validation des données du formulaire
        $validatedData = $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:employees,email,'.$id,
            'department_id' => 'required|exists:departments,id',
            'position' => 'required|string|max:255',
            'effective_date' => 'required|date',
            'phone' => 'nullable|string|max:20',
            'salary' => 'nullable|numeric|min:0',
            'status' => 'required|in:actif,inactif,congé',
            'address' => 'nullable|string',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'notes' => 'nullable|string',
        ]);

        // Récupérer l'employé à modifier
        $employee = Employee::findOrFail($id);

        // Traiter la photo de profil si elle est fournie
        if ($request->hasFile('profile_photo')) {
            // Supprimer l'ancienne photo si elle existe
            if ($employee->profile_photo && Storage::disk('public')->exists($employee->profile_photo)) {
                Storage::disk('public')->delete($employee->profile_photo);
            }
            // Enregistrer la nouvelle photo
            $path = $request->file('profile_photo')->store('profile_photos', 'public');
            $validatedData['profile_photo'] = $path;


        }

        // Mettre à jour l'employé avec les données validées
        $employee->update($validatedData);

        // Rediriger avec un message de succès
        return redirect()->route('employees.show', $employee->id)
            ->with('success', 'Les informations de l\'employé ont été mises à jour avec succès.');

    } catch (\Exception $e) {
        // Gérer les erreurs et rediriger avec un message d'erreur
        return redirect()->back()
            ->withInput()
            ->with('error', 'Une erreur est survenue lors de la mise à jour des informations: ' . $e->getMessage());
    }
}
    /**
     * Affiche le formulaire de confirmation de suppression d'un employé.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function confirmDelete($id)
    {
        $employee = Employee::findOrFail($id);
        return view('employees.confirm_delete', compact('employee'));
    }


    /**
     * Supprime un employé spécifique.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $employee = Employee::findOrFail($id);

        // Supprimer la photo de profil si elle existe
        if ($employee->profile_photo) {
            Storage::disk('public')->delete($employee->profile_photo);
        }

        $employee->delete();
        return redirect()->route('employees.index')->with('success', 'Employé supprimé avec succès');
    }
}
