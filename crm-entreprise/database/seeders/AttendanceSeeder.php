<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Attendance;

use App\Models\Employee;
use Carbon\Carbon;

class AttendanceSeeder extends Seeder
{
    public function run()
    {
        // Pour chaque employé, on crée un enregistrement today
        $today = Carbon::today()->toDateString();

        Employee::all()->each(function($employee) use ($today) {
            Attendance::create([
                'employee_id' => $employee->id,
                'date'        => $today,
                // Affecte aléatoirement present ou absent
                'status'      => collect(['present','absent'])->random(),
                'note'        => null,
            ]);
        });
    }
}
