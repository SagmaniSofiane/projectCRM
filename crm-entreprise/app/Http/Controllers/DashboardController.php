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
    $totalEmployees = Employee::count();
    $openJobs = Job::where('status', 'open')->count();

    $today = Carbon::now('Africa/Casablanca')->startOfDay();

    $presentToday = Attendance::where('date', $today)
        ->where('status', 'present')
        ->count();

    $absentToday = Attendance::where('date', $today)
        ->where('status', 'absent')
        ->count();

    $startOfWeek = Carbon::now('Africa/Casablanca')->startOfWeek();
    $endOfWeek = Carbon::now('Africa/Casablanca')->endOfWeek()->endOfDay();

    $startOfWeekUtc = $startOfWeek->copy()->utc();
    $endOfWeekUtc = $endOfWeek->copy()->utc();

    $interviewsThisWeek = Interview::whereBetween('scheduled_at', [$startOfWeekUtc, $endOfWeekUtc])
        ->where('status', 'scheduled')
        ->with('employee')
        ->get();

    $averageSalary = Salary::join('employees', 'salaries.employee_id', '=', 'employees.id')
        ->whereIn('salaries.id', function($query) {
            $query->select(DB::raw('MAX(id)'))
                ->from('salaries')
                ->groupBy('employee_id');
        })
        ->avg('amount');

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