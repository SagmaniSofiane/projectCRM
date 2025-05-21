<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Department;
use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Writer\Csv;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Font;
use Barryvdh\Snappy\Facades\SnappyPdf as PDF;
use Barryvdh\Snappy\Facades\SnappyImage as Image;


class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $query = Attendance::query();

        if ($request->filled('date')) {
            $query->whereDate('date', $request->date);
        }

        if ($request->filled('department')) {
            $query->whereHas('employee.department', function ($q) use ($request) {
                $q->where('id', $request->department);
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        // Important : exécuter la requête
        $attendances = $query->with('employee.department')->orderByDesc('date')->paginate(20);

        $statQuery = Attendance::query();

        if ($request->filled('date')) {
            $statQuery->whereDate('date', $request->date);
        }

        if ($request->filled('department')) {
            $statQuery->whereHas('employee.department', function ($q) use ($request) {
                $q->where('id', $request->department);
            });
        }

        if ($request->filled('employee_id')) {
            $statQuery->where('employee_id', $request->employee_id);
        }

        $presentToday = (clone $statQuery)->where('status', 'present')->count();
        $absentToday = (clone $statQuery)->where('status', 'absent')->count();
        $lateToday = (clone $statQuery)->where('status', 'late')->count();

        return view('attendances.index', compact('attendances', 'presentToday', 'absentToday', 'lateToday'));
    }

    public function create()
    {
        // Récupérer tous les employés pour le formulaire de création
        $employees = Employee::with('department')->whereNotNull('department_id')->orderBy('nom')->get();
        $departments = Department::orderBy('name')->get();

        return view('attendances.create', compact('employees', 'departments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'date' => 'required|date',
            'status' => 'required|in:present,absent,late,half_day',
            'note' => 'nullable|string|max:255',
        ]);

        // Vérifier si un enregistrement existe déjà pour cet employé à cette date
        $existingAttendance = Attendance::where('employee_id', $request->employee_id)
                                       ->whereDate('date', $request->date)
                                       ->first();

        if ($existingAttendance) {
            return redirect()->back()
                            ->withInput()
                            ->withErrors(['employee_id' => 'Un enregistrement de présence existe déjà pour cet employé à cette date.']);
        }

        Attendance::create([
            'employee_id' => $request->employee_id,
            'date' => $request->date,
            'status' => $request->status,
            'note' => $request->note,
        ]);

        return redirect()->route('attendances.index')
                        ->with('success', 'Enregistrement de présence créé avec succès');
    }

    public function show(string $id)
    {
        $attendance = Attendance::with(['employee.department'])->findOrFail($id);
        return view('attendances.show', compact('attendance'));
    }

    public function edit(string $id)
    {
        $attendance = Attendance::with(['employee.department'])->findOrFail($id);
        return view('attendances.edit', compact('attendance'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'date' => 'required|date',
            'status' => 'required|in:present,absent,late,half_day',
            'note' => 'nullable|string|max:255',
        ]);

        $attendance = Attendance::findOrFail($id);

        // Vérifier si un autre enregistrement existe déjà pour cet employé à cette date (sauf celui-ci)
        $existingAttendance = Attendance::where('employee_id', $attendance->employee_id)
                                       ->where('id', '!=', $id)
                                       ->whereDate('date', $request->date)
                                       ->first();

        if ($existingAttendance) {
            return redirect()->back()
                            ->withInput()
                            ->withErrors(['date' => 'Un autre enregistrement de présence existe déjà pour cet employé à cette date.']);
        }

        $attendance->date = $request->date;
        $attendance->status = $request->status;
        $attendance->note = $request->note;
        $attendance->save();

        return redirect()->route('attendances.index')
                         ->with('success', 'Enregistrement de présence mis à jour avec succès');
    }

    public function destroy(string $id)
    {
        $attendance = Attendance::findOrFail($id);
        $attendance->delete();

        return redirect()->route('attendances.index')
                         ->with('success', 'Enregistrement de présence supprimé avec succès');
    }

    







}

