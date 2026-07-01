<?php

namespace Database\Seeders;

use App\Models\Subject;
use App\Models\Semester;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        $currentSemester = Semester::where('is_current', true)->first();

        $subjects = [
            // Instructor 1 (Prof. Maria Santos, user_id = 2)
            ['code' => 'IT101', 'name' => 'Introduction to Computing',       'units' => 3, 'department_id' => 1, 'instructor_id' => 2, 'description' => 'Fundamentals of computer systems and basic computing concepts.'],
            ['code' => 'IT102', 'name' => 'Computer Programming 1',          'units' => 3, 'department_id' => 1, 'instructor_id' => 2, 'description' => 'Introduction to programming using Python.'],

            // Instructor 2 (Prof. Juan Dela Cruz, user_id = 3)
            ['code' => 'IT201', 'name' => 'Data Structures and Algorithms',  'units' => 3, 'department_id' => 1, 'instructor_id' => 3, 'description' => 'Study of data organization and algorithm design.'],
            ['code' => 'IT202', 'name' => 'Web Development',                 'units' => 3, 'department_id' => 1, 'instructor_id' => 3, 'description' => 'Frontend and backend web technologies.'],

            // Instructor 3 (Prof. Ana Reyes, user_id = 4)
            ['code' => 'CS101', 'name' => 'Discrete Mathematics',            'units' => 3, 'department_id' => 2, 'instructor_id' => 4, 'description' => 'Mathematical foundations for computer science.'],
            ['code' => 'CS201', 'name' => 'Operating Systems',               'units' => 3, 'department_id' => 2, 'instructor_id' => 4, 'description' => 'Concepts of process management, memory, and file systems.'],

            // Instructor 4 (Prof. Carlos Garcia, user_id = 5)
            ['code' => 'IS101', 'name' => 'Information Systems Fundamentals','units' => 3, 'department_id' => 3, 'instructor_id' => 5, 'description' => 'Overview of information systems in organizations.'],
            ['code' => 'IS201', 'name' => 'Database Management Systems',     'units' => 3, 'department_id' => 3, 'instructor_id' => 5, 'description' => 'Relational database design, SQL, and normalization.'],

            // General subjects
            ['code' => 'GE101', 'name' => 'Mathematics in the Modern World', 'units' => 3, 'department_id' => 1, 'instructor_id' => 2, 'description' => 'Mathematical concepts and their real-world applications.'],
            ['code' => 'GE102', 'name' => 'Purposive Communication',         'units' => 3, 'department_id' => 1, 'instructor_id' => 3, 'description' => 'Effective communication in various contexts.'],
        ];

        foreach ($subjects as $sub) {
            Subject::create(array_merge($sub, [
                'semester_id' => $currentSemester?->id,
                'is_active'   => true,
            ]));
        }
    }
}
