<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Salary;
use App\Models\Attendance;
use App\Models\Interview;
use App\Models\Job;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Créer un utilisateur admin
        User::firstOrCreate(
            ['email' => 'sofiane@example.com'],
            [
                'name' => 'Sofiane Sagmani',
                'password' => bcrypt('password'),
            ]
        );

        // Départements
        Department::factory(10)->create();

        // Employés
        Employee::factory(50)->create();

        // Salaires
        Salary::factory(50)->create();

        // Présences
        Attendance::factory(100)->create();

        // Interviews
        Interview::factory(30)->create();

        // Jobs
        Job::factory(20)->create();
    }
}









// namespace Database\Seeders;
// use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
// use Illuminate\Database\Seeder;
// use App\Models\Department;
// class DatabaseSeeder extends Seeder
// {
//     /**
//      * Seed the application's database.
//      */
//     public function run(): void
//     {
//         // Créer un utilisateur admin
//         User::firstOrCreate(
//           ['email' => 'sofiane@example.com'], // الشرط باش يتحقق
//          [
//         'name' => 'sofiane sagmani',
//         'password' => bcrypt('password'),
//         ]
// );



//         // D'abord créer les départements
//         $this->call(DepartmentSeeder::class);

//         // Puis les employés (car ils ont besoin de department_id)
//         $this->call(EmployeeSeeder::class);
//         $this->call(SalarySeeder::class);
//         $this->call(AttendanceSeeder::class);
//         $this->call(InterviewSeeder::class);
//         $this->call(JobSeeder::class);

//     }

// }


