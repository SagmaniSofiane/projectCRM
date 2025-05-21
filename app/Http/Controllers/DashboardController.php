<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Interview;
use App\Models\Job;
use App\Models\Salary;
use Carbon\Carbon;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // Redirige si l'utilisateur n'est pas authentifié
    }
    public function index()
    {
        // Nombre total d'employés
        $totalEmployees = Employee::count();

        // Nombre total d'emplois disponibles
        $openJobs = Job::where('status', 'open')->count();

        // Nombre d'employés présents aujourd'hui
        $today = Carbon::today();
        $presentToday = Attendance::where('date', $today)
            ->where('status', 'present')
            ->count();

        // Nombre d'employés absents aujourd'hui
        $absentToday = Attendance::where('date', $today)
            ->where('status', 'absent')
            ->count();

        // Entretiens prévus cette semaine
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();

        $interviewsThisWeek = Interview::whereBetween('scheduled_at', [$startOfWeek, $endOfWeek])
            ->where('status', 'scheduled')
            ->with('employee')
            ->get();

        // Salaire moyen
        $averageSalary = Salary::join('employees', 'salaries.employee_id', '=', 'employees.id')
            ->select('salaries.*')
            ->whereIn('salaries.id', function($query) {
                $query->select(DB::raw('MAX(id)'))
                    ->from('salaries')
                    ->groupBy('employee_id');
            })
            ->avg('amount');

        // Récupération des 5 derniers employés ajoutés
        $recentEmployees = Employee::with('department')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'totalEmployees',
            'openJobs',
            'presentToday',
            'absentToday',
            'interviewsThisWeek',
            'averageSalary',
            'recentEmployees'
        ));
    }
}
