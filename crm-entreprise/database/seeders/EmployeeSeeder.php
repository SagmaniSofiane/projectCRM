<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Employee;

use App\Models\Department;
class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    public function run(): void
    {
        $departments = Department::all(); // Récupère tous les départements

        Employee::factory(150)->make()->each(function ($employee) use ($departments) {
            $employee->department_id = $departments->random()->id;
            $employee->save();
        });
    }

}
