<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ── Admin ──
        User::create([
            'name' => 'System Administrator',
            'email' => 'admin@citci.edu.ph',
            'password' => bcrypt('password123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // ── Instructors ──
        $instructors = [
            ['name' => 'Prof. Maria Santos', 'email' => 'instructor1@citci.edu.ph', 'employee_id' => 'EMP-001', 'department_id' => 1],
            ['name' => 'Prof. Juan Dela Cruz', 'email' => 'instructor2@citci.edu.ph', 'employee_id' => 'EMP-002', 'department_id' => 1],
            ['name' => 'Prof. Ana Reyes', 'email' => 'instructor3@citci.edu.ph', 'employee_id' => 'EMP-003', 'department_id' => 2],
            ['name' => 'Prof. Carlos Garcia', 'email' => 'instructor4@citci.edu.ph', 'employee_id' => 'EMP-004', 'department_id' => 3],
        ];

        foreach ($instructors as $inst) {
            User::create(array_merge($inst, [
                'password' => bcrypt('password123'),
                'role' => 'instructor',
                'is_active' => true,
            ]));
        }

        // ── Students ──
        $studentNames = [
            'Andrei Villanueva', 'Bianca Aquino', 'Carlo Mendoza', 'Diana Torres',
            'Elijah Ramos', 'Fatima Cruz', 'Gabriel Lim', 'Hannah Fernandez',
            'Ivan Pascual', 'Jasmine Bautista', 'Kevin Soriano', 'Lara Jimenez',
            'Miguel Navarro', 'Nicole Espiritu', 'Oliver Castillo', 'Patricia Manalo',
            'Quentin Rivera', 'Rosa Salazar', 'Samuel Tan', 'Trisha Velasco',
        ];

        foreach ($studentNames as $index => $name) {
            $num = str_pad($index + 1, 5, '0', STR_PAD_LEFT);
            User::create([
                'name' => $name,
                'email' => 'student' . ($index + 1) . '@citci.edu.ph',
                'password' => bcrypt('password123'),
                'role' => 'student',
                'student_id' => '2025-' . $num,
                'department_id' => ($index % 4) + 1, // Distribute across departments
                'year_level' => ['1st', '2nd', '3rd', '4th'][$index % 4],
                'is_active' => true,
            ]);
        }
    }
}
