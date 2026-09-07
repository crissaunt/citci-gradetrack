<?php

namespace Database\Seeders;

use App\Models\College;
use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $cite = College::where('code', 'CITE')->first();
        $chmt = College::where('code', 'CHMT')->first();
        $cba  = College::where('code', 'CBA')->first();

        $departments = [
            // CITE Departments
            ['college_id' => $cite?->id, 'code' => 'BSIT', 'name' => 'Bachelor of Science in Information Technology', 'description' => 'Focuses on IT infrastructure, web development, and systems administration.'],
            ['college_id' => $cite?->id, 'code' => 'BSCS', 'name' => 'Bachelor of Science in Computer Science', 'description' => 'Emphasizes algorithms, software engineering, and computational theory.'],
            ['college_id' => $cite?->id, 'code' => 'BSIS', 'name' => 'Bachelor of Science in Information Systems', 'description' => 'Integrates business processes with information technology solutions.'],
            ['college_id' => $cite?->id, 'code' => 'ACT',  'name' => 'Associate in Computer Technology', 'description' => 'Two-year program covering computer fundamentals and technical skills.'],

            // CHMT Departments
            ['college_id' => $chmt?->id, 'code' => 'BSHM', 'name' => 'Bachelor of Science in Hospitality Management', 'description' => 'Prepares students for management roles in the hospitality and food service industry.'],
            ['college_id' => $chmt?->id, 'code' => 'BSTM', 'name' => 'Bachelor of Science in Tourism Management', 'description' => 'Focuses on travel, tour operations, destination marketing, and eco-tourism.'],

            // CBA Departments
            ['college_id' => $cba?->id,  'code' => 'BSA',  'name' => 'Bachelor of Science in Accountancy', 'description' => 'Provides rigorous accounting, auditing, and financial management education.'],
            ['college_id' => $cba?->id,  'code' => 'BSBA', 'name' => 'Bachelor of Science in Business Administration', 'description' => 'Covers marketing, financial management, human resources, and entrepreneurship.'],
        ];

        foreach ($departments as $dept) {
            Department::firstOrCreate(['code' => $dept['code']], $dept);
        }
    }
}
