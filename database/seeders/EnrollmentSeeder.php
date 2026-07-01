<?php

namespace Database\Seeders;

use App\Models\Enrollment;
use App\Models\User;
use App\Models\Subject;
use App\Models\Semester;
use Illuminate\Database\Seeder;

class EnrollmentSeeder extends Seeder
{
    public function run(): void
    {
        $activeSemester = Semester::where('is_current', true)->first();
        if (!$activeSemester) {
            $activeSemester = Semester::first();
        }
        
        $students = User::where('role', 'student')->get();
        $subjects = Subject::all();

        foreach ($students as $student) {
            // Each student enrolls in 4-6 subjects from their department + general
            $deptSubjects = $subjects->where('department_id', $student->department_id);
            $generalSubjects = $subjects->whereIn('code', ['GE101', 'GE102']);

            $enrollSubjects = $deptSubjects->merge($generalSubjects)->take(6);

            foreach ($enrollSubjects as $subject) {
                Enrollment::create([
                    'student_id'  => $student->id,
                    'subject_id'  => $subject->id,
                    'semester_id' => $activeSemester->id,
                    'status'      => 'enrolled',
                ]);
            }
        }
    }
}
