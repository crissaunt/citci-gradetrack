<?php

namespace Database\Seeders;

use App\Models\Semester;
use Illuminate\Database\Seeder;

class SemesterSeeder extends Seeder
{
    public function run(): void
    {
        Semester::create([
            'name'        => '1st Semester',
            'school_year' => '2024-2025',
            'start_date'  => '2024-08-12',
            'end_date'    => '2024-12-20',
            'is_current'  => false,
        ]);

        Semester::create([
            'name'        => '2nd Semester',
            'school_year' => '2024-2025',
            'start_date'  => '2025-01-06',
            'end_date'    => '2025-05-30',
            'is_current'  => false,
        ]);

        Semester::create([
            'name'        => '1st Semester',
            'school_year' => '2025-2026',
            'start_date'  => '2025-08-11',
            'end_date'    => '2025-12-19',
            'is_current'  => true,  // Current active semester
        ]);
    }
}
