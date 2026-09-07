<?php

namespace Database\Seeders;

use App\Models\College;
use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $cite = College::where('code', 'CITE')->first();
        $chmt = College::where('code', 'CHMT')->first();
        $cba  = College::where('code', 'CBA')->first();

        $bsit = Department::where('code', 'BSIT')->first();
        $bscs = Department::where('code', 'BSCS')->first();
        $bshm = Department::where('code', 'BSHM')->first();
        $bsba = Department::where('code', 'BSBA')->first();

        // ── 1. System Administrator ──
        User::firstOrCreate(
            ['email' => 'admin@citci.edu.ph'],
            [
                'name' => 'System Administrator',
                'password' => bcrypt('password123'),
                'role' => 'system_admin',
                'is_active' => true,
            ]
        );

        // ── 2. Deans (Dynamic per College) ──
        $deans = [
            [
                'name' => 'Dr. Eduardo Valenzuela',
                'email' => 'dean.cite@citci.edu.ph',
                'employee_id' => 'DEAN-CITE-01',
                'college_id' => $cite?->id,
                'role' => 'dean',
            ],
            [
                'name' => 'Dr. Corazon Morales',
                'email' => 'dean.chmt@citci.edu.ph',
                'employee_id' => 'DEAN-CHMT-01',
                'college_id' => $chmt?->id,
                'role' => 'dean',
            ],
            [
                'name' => 'Dr. Roberto Santiago',
                'email' => 'dean.cba@citci.edu.ph',
                'employee_id' => 'DEAN-CBA-01',
                'college_id' => $cba?->id,
                'role' => 'dean',
            ],
        ];

        foreach ($deans as $d) {
            User::firstOrCreate(
                ['email' => $d['email']],
                array_merge($d, [
                    'password' => bcrypt('password123'),
                    'is_active' => true,
                ])
            );
        }

        // ── 3. Department Heads (Dynamic per Department) ──
        $deptHeads = [
            [
                'name' => 'Engr. Michael Tan',
                'email' => 'head.it@citci.edu.ph',
                'employee_id' => 'DH-BSIT-01',
                'college_id' => $cite?->id,
                'department_id' => $bsit?->id,
                'role' => 'department_head',
            ],
            [
                'name' => 'Prof. Ronald Diaz',
                'email' => 'head.cs@citci.edu.ph',
                'employee_id' => 'DH-BSCS-01',
                'college_id' => $cite?->id,
                'department_id' => $bscs?->id,
                'role' => 'department_head',
            ],
            [
                'name' => 'Prof. Teresa Lopez',
                'email' => 'head.hm@citci.edu.ph',
                'employee_id' => 'DH-BSHM-01',
                'college_id' => $chmt?->id,
                'department_id' => $bshm?->id,
                'role' => 'department_head',
            ],
            [
                'name' => 'Prof. Victoriano Cruz',
                'email' => 'head.ba@citci.edu.ph',
                'employee_id' => 'DH-BSBA-01',
                'college_id' => $cba?->id,
                'department_id' => $bsba?->id,
                'role' => 'department_head',
            ],
        ];

        foreach ($deptHeads as $dh) {
            User::firstOrCreate(
                ['email' => $dh['email']],
                array_merge($dh, [
                    'password' => bcrypt('password123'),
                    'is_active' => true,
                ])
            );
        }

        // ── 4. Instructors ──
        $instructors = [
            ['name' => 'Prof. Maria Santos', 'email' => 'instructor1@citci.edu.ph', 'employee_id' => 'EMP-001', 'college_id' => $cite?->id, 'department_id' => $bsit?->id ?? 1],
            ['name' => 'Prof. Juan Dela Cruz', 'email' => 'instructor2@citci.edu.ph', 'employee_id' => 'EMP-002', 'college_id' => $cite?->id, 'department_id' => $bsit?->id ?? 1],
            ['name' => 'Prof. Ana Reyes', 'email' => 'instructor3@citci.edu.ph', 'employee_id' => 'EMP-003', 'college_id' => $cite?->id, 'department_id' => $bscs?->id ?? 2],
            ['name' => 'Prof. Carlos Garcia', 'email' => 'instructor4@citci.edu.ph', 'employee_id' => 'EMP-004', 'college_id' => $cite?->id, 'department_id' => $bsit?->id ?? 1],
        ];

        foreach ($instructors as $inst) {
            User::firstOrCreate(
                ['email' => $inst['email']],
                array_merge($inst, [
                    'password' => bcrypt('password123'),
                    'role' => 'instructor',
                    'is_active' => true,
                ])
            );
        }

        // ── 5. Students ──
        $studentNames = [
            'Andrei Villanueva', 'Bianca Aquino', 'Carlo Mendoza', 'Diana Torres',
            'Elijah Ramos', 'Fatima Cruz', 'Gabriel Lim', 'Hannah Fernandez',
            'Ivan Pascual', 'Jasmine Bautista', 'Kevin Soriano', 'Lara Jimenez',
            'Miguel Navarro', 'Nicole Espiritu', 'Oliver Castillo', 'Patricia Manalo',
            'Quentin Rivera', 'Rosa Salazar', 'Samuel Tan', 'Trisha Velasco',
        ];

        $deptIds = array_filter([$bsit?->id, $bscs?->id, $bshm?->id, $bsba?->id]);
        if (empty($deptIds)) $deptIds = [1, 2, 3, 4];
        $deptIds = array_values($deptIds);

        foreach ($studentNames as $index => $name) {
            $num = str_pad($index + 1, 5, '0', STR_PAD_LEFT);
            $chosenDeptId = $deptIds[$index % count($deptIds)];
            $deptModel = Department::find($chosenDeptId);

            User::firstOrCreate(
                ['email' => 'student' . ($index + 1) . '@citci.edu.ph'],
                [
                    'name' => $name,
                    'password' => bcrypt('password123'),
                    'role' => 'student',
                    'student_id' => '2025-' . $num,
                    'college_id' => $deptModel?->college_id ?? $cite?->id,
                    'department_id' => $chosenDeptId,
                    'year_level' => ['1st', '2nd', '3rd', '4th'][$index % 4],
                    'is_active' => true,
                ]
            );
        }
    }
}
