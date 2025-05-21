<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Department;
class DatabaseSeeder extends Seeder 
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Créer un utilisateur admin
        User::factory()->create([
            'name' => 'adil chbani',
            'email' => 'adilchbani514@gmail.com',
            'password' => bcrypt('password'),

            
        ],  
    );

        // D'abord créer les départements
        $this->call(DepartmentSeeder::class);

        // Puis les employés (car ils ont besoin de department_id)
        $this->call(EmployeeSeeder::class);
        $this->call(SalarySeeder::class);
        $this->call(AttendanceSeeder::class);
        $this->call(InterviewSeeder::class);
        $this->call(JobSeeder::class);

    }

}
