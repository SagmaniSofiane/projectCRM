<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\InterviewController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\SalaryController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resources([
    'employees' => EmployeeController::class,
    'departments' => DepartmentController::class,
    'attendances' => AttendanceController::class,
    'salaries' => SalaryController::class,
    'interviews' => InterviewController::class,
    'jobs' => JobController::class,

]);

Route::get('jobs', [JobController::class, 'index'])->name('jobs.index');
use App\Http\Controllers\AuthController;

Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::post('logout', [AuthController::class, 'logout'])->name('logout');
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    });
});

// Route protégée par l'authentification
Route::middleware(['auth'])->get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');



// Déconnexion de l'utilisateur
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/salaries/export', [SalaryController::class, 'export'])->name('salaries.export');
Route::get('/attendances/export', [AttendanceController::class, 'export'])->name('attendances.export');
Route::get('attendances/create', [AttendanceController::class, 'create'])->name('attendances.create');




