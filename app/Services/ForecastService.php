<?php

namespace App\Services;

use App\Models\Grade;
use App\Models\Assessment;
use App\Models\AssessmentCategory;
use App\Models\Enrollment;
use App\Models\GradeSummary;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ForecastService
{
    private string $baseUrl;
    private float  $riskThreshold;

    public function __construct()
    {
        $this->baseUrl       = config('services.forecasting.url', 'http://127.0.0.1:8001');
        $this->riskThreshold = (float) config('services.forecasting.risk_threshold', 0.7);
    }

    /**
     * Check if the Python forecasting ML service is reachable and running.
     */
    public function checkHealth(): bool
    {
        try {
            $response = Http::timeout(3)->get("{$this->baseUrl}/health");
            return $response->successful();
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Run a prediction for a single student in a single subject using the Python ML service.
     * Throws an exception or returns null if the ML service is unavailable.
     */
    public function predict(int $studentId, int $subjectId, ?int $quarter = null): ?array
    {
        $features = $this->buildFeatures($studentId, $subjectId, $quarter);

        if ($features === null) {
            return null;
        }

        try {
            $response = Http::timeout(config('services.forecasting.timeout', 30))
                ->post("{$this->baseUrl}/predict", array_merge($features, [
                    'student_id' => $studentId,
                ]));

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('Forecast service returned non-2xx response', [
                'status' => $response->status(),
                'body'   => $response->body(),
            ]);

            throw new \RuntimeException("Forecasting service responded with HTTP error {$response->status()}.");
        } catch (\Exception $e) {
            Log::error('Python forecasting service unavailable.', [
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Collect grade features for a student-subject pair.
     */
    private function buildFeatures(int $studentId, int $subjectId, ?int $quarter = null): ?array
    {
        $enrollment = Enrollment::where('student_id', $studentId)
            ->where('subject_id', $subjectId)
            ->first();

        if (!$enrollment) return null;

        $categories = AssessmentCategory::with(['assessments' => function($q) use ($quarter) {
                if ($quarter !== null) {
                    $q->where('quarter', $quarter);
                }
            }])->where('subject_id', $subjectId)->get();

        $features = [
            'quiz_avg'               => 0,
            'performance_task_score' => 0,
            'exam_score'             => 0,
            'historical_grade_trend' => 0,
        ];

        // Written Works (quizzes/seatwork) → quiz_avg
        $wwCat = $categories->firstWhere('name', 'Written Works');
        if ($wwCat) {
            $wwIds  = $wwCat->assessments->pluck('id');
            $wwGrades = Grade::where('student_id', $studentId)->whereIn('assessment_id', $wwIds)->get();
            $wwTotal  = $wwCat->assessments->sum('total_score');
            if ($wwTotal > 0) {
                $features['quiz_avg'] = round($wwGrades->sum('score') / $wwTotal * 100, 2);
            }
        }

        // Performance Tasks → performance_task_score
        $ptCat = $categories->firstWhere('name', 'Performance Tasks');
        if ($ptCat) {
            $ptIds  = $ptCat->assessments->pluck('id');
            $ptGrades = Grade::where('student_id', $studentId)->whereIn('assessment_id', $ptIds)->get();
            $ptTotal  = $ptCat->assessments->sum('total_score');
            if ($ptTotal > 0) {
                $features['performance_task_score'] = round($ptGrades->sum('score') / $ptTotal * 100, 2);
            }
        }

        // Major Exams → exam_score
        $exCat = $categories->firstWhere('name', 'Major Exams');
        if ($exCat) {
            $exIds  = $exCat->assessments->pluck('id');
            $exGrades = Grade::where('student_id', $studentId)->whereIn('assessment_id', $exIds)->get();
            $exTotal  = $exCat->assessments->sum('total_score');
            if ($exTotal > 0) {
                $features['exam_score'] = round($exGrades->sum('score') / $exTotal * 100, 2);
            }
        }

        // Historical trend: use the official Quarterly Grade (final_grade, DepEd 0-100 scale) from prior terms.
        // This is the grade that appears on DepEd report cards.
        $pastSummaries = GradeSummary::where('student_id', $studentId)->get();
        if ($pastSummaries->isNotEmpty()) {
            // Use the transmuted quarterly grade (final_grade) as the historical trend feature
            $features['historical_grade_trend'] = round($pastSummaries->avg('final_grade'), 2);
        } else {
            // No prior history: use current PS average as proxy
            $features['historical_grade_trend'] = round(
                collect([$features['quiz_avg'], $features['performance_task_score'], $features['exam_score']])->avg(),
                2
            );
        }

        return $features;
    }
}
