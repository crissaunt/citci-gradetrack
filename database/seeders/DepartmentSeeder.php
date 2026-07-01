<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            ['code' => 'BSIT', 'name' => 'Bachelor of Science in Information Technology', 'description' => 'Focuses on IT infrastructure, web development, and systems administration.'],
            ['code' => 'BSCS', 'name' => 'Bachelor of Science in Computer Science', 'description' => 'Emphasizes algorithms, software engineering, and computational theory.'],
            ['code' => 'BSIS', 'name' => 'Bachelor of Science in Information Systems', 'description' => 'Integrates business processes with information technology solutions.'],
            ['code' => 'ACT', 'name' => 'Associate in Computer Technology', 'description' => 'Two-year program covering computer fundamentals and technical skills.'],
        ];

        foreach ($departments as $dept) {
            Department::create($dept);
        }
    }
}
