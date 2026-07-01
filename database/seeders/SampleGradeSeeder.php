<?php

namespace Database\Seeders;

use App\Models\AssessmentCategory;
use App\Models\Assessment;
use App\Models\Grade;
use App\Models\Enrollment;
use App\Models\Semester;
use App\Models\Subject;
use Illuminate\Database\Seeder;

class SampleGradeSeeder extends Seeder
{
    public function run(): void
    {
        $activeSemester = Semester::where('is_current', true)->first();
        if (!$activeSemester) {
            $activeSemester = Semester::first();
        }
        
        $subjects = Subject::all();

        foreach ($subjects as $subject) {
            // Create assessment categories for each subject
            $categories = [
                ['name' => 'Written Works', 'type' => 'written_works', 'weight' => 30.00, 'sort_order' => 1],
                ['name' => 'Performance Tasks', 'type' => 'performance_tasks', 'weight' => 40.00, 'sort_order' => 2],
                ['name' => 'Major Exams', 'type' => 'major_exams', 'weight' => 30.00, 'sort_order' => 3],
            ];

            foreach ($categories as $catData) {
                $category = AssessmentCategory::create(array_merge($catData, [
                    'subject_id' => $subject->id,
                ]));

                // Create assessments per category distributed across Q1-Q4
                $assessments = [];
                if ($catData['name'] === 'Written Works') {
                    $assessments = [
                        ['name' => 'Quiz 1', 'total_score' => 30, 'sort_order' => 1, 'quarter' => 1],
                        ['name' => 'Quiz 2', 'total_score' => 30, 'sort_order' => 2, 'quarter' => 2],
                        ['name' => 'Quiz 3', 'total_score' => 50, 'sort_order' => 3, 'quarter' => 3],
                        ['name' => 'Seatwork 1', 'total_score' => 20, 'sort_order' => 4, 'quarter' => 4],
                    ];
                } elseif ($catData['name'] === 'Performance Tasks') {
                    $assessments = [
                        ['name' => 'Laboratory Exercise 1', 'total_score' => 50, 'sort_order' => 1, 'quarter' => 1],
                        ['name' => 'Laboratory Exercise 2', 'total_score' => 50, 'sort_order' => 2, 'quarter' => 2],
                        ['name' => 'Project', 'total_score' => 100, 'sort_order' => 3, 'quarter' => 3],
                        ['name' => 'Skills Test', 'total_score' => 50, 'sort_order' => 4, 'quarter' => 4],
                    ];
                } else {
                    $assessments = [
                        ['name' => '1st Quarter Exam', 'total_score' => 100, 'sort_order' => 1, 'quarter' => 1],
                        ['name' => '2nd Quarter Exam', 'total_score' => 100, 'sort_order' => 2, 'quarter' => 2],
                        ['name' => '3rd Quarter Exam', 'total_score' => 100, 'sort_order' => 3, 'quarter' => 3],
                        ['name' => '4th Quarter Exam', 'total_score' => 100, 'sort_order' => 4, 'quarter' => 4],
                    ];
                }

                foreach ($assessments as $assessData) {
                    Assessment::create(array_merge($assessData, [
                        'assessment_category_id' => $category->id,
                        'subject_id'             => $subject->id,
                        'date_given'             => now()->subDays(rand(1, 30)),
                    ]));
                }
            }

            // Create sample grades for enrolled students
            $enrollments = Enrollment::where('subject_id', $subject->id)
                ->where('semester_id', $activeSemester->id)
                ->get();

            $allAssessments = Assessment::where('subject_id', $subject->id)->get();

            foreach ($enrollments as $enrollment) {
                // Determine student performance tier (creates varied grade distributions)
                $tier = $this->getStudentTier($enrollment->student_id);

                foreach ($allAssessments as $assessment) {
                    $score = $this->generateScore($assessment->total_score, $tier);

                    Grade::create([
                        'student_id'    => $enrollment->student_id,
                        'assessment_id' => $assessment->id,
                        'score'         => $score,
                    ]);
                }
            }
        }
    }

    /**
     * Assign performance tier to create realistic grade distributions.
     * Based on student_id modulo to get consistent results.
     */
    private function getStudentTier(int $studentId): string
    {
        $mod = $studentId % 5;
        return match($mod) {
            0 => 'excellent',    // 90-100%
            1 => 'good',        // 80-92%
            2 => 'average',     // 70-85%
            3 => 'below_avg',   // 55-75%
            4 => 'at_risk',     // 40-65%
        };
    }

    /**
     * Generate a realistic score based on performance tier.
     */
    private function generateScore(float $totalPoints, string $tier): float
    {
        $ranges = [
            'excellent' => [0.88, 0.98],
            'good'      => [0.78, 0.92],
            'average'   => [0.68, 0.85],
            'below_avg' => [0.55, 0.75],
            'at_risk'   => [0.35, 0.62],
        ];

        [$min, $max] = $ranges[$tier];
        $percentage = $min + (mt_rand() / mt_getrandmax()) * ($max - $min);

        return round($totalPoints * $percentage, 2);
    }
}
