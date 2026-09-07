<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * Run in order: departments → semesters → academic_periods → users → subjects → enrollments → grades.
     */
    public function run(): void
    {
        $this->call([
            CollegeSeeder::class,
            DepartmentSeeder::class,
            SemesterSeeder::class,
            AcademicPeriodSeeder::class,
            UserSeeder::class,
            SubjectSeeder::class,
            EnrollmentSeeder::class,
            SampleGradeSeeder::class,
        ]);
    }
}
