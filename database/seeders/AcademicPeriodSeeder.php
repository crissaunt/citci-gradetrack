<?php

namespace Database\Seeders;

use App\Models\AcademicPeriod;
use Illuminate\Database\Seeder;

class AcademicPeriodSeeder extends Seeder
{
    public function run(): void
    {
        AcademicPeriod::create([
            'school_year' => '2024-2025',
            'semester' => '1st',
            'start_date' => '2024-08-12',
            'end_date' => '2024-12-20',
            'is_active' => false,
        ]);

        AcademicPeriod::create([
            'school_year' => '2024-2025',
            'semester' => '2nd',
            'start_date' => '2025-01-06',
            'end_date' => '2025-05-30',
            'is_active' => false,
        ]);

        AcademicPeriod::create([
            'school_year' => '2025-2026',
            'semester' => '1st',
            'start_date' => '2025-08-11',
            'end_date' => '2025-12-19',
            'is_active' => true,  // Current active semester
        ]);
    }
}
