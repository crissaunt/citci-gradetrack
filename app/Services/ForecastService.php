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
     * Run a prediction for a single student in a single subject.
     * Falls back to rule-based calculation if the ML service is unavailable.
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

            Log::warning('Forecast service returned non-2xx response', [
                'status' => $response->status(),
                'body'   => $response->body(),
            ]);
        } catch (\Exception $e) {
            Log::error('Forecast service unavailable, using rule-based fallback.', [
                'error' => $e->getMessage(),
            ]);
        }

        // ── Rule-based fallback ────────────────────────────────────────────
        return $this->ruleBasedFallback($features, $studentId);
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

    /**
     * Simple rule-based risk classification when ML service is unavailable.
     */
    private function ruleBasedFallback(array $features, int $studentId): array
    {
        $scores = array_filter([
            $features['quiz_avg'],
            $features['performance_task_score'],
            $features['exam_score'],
        ], fn ($v) => $v > 0);

        $avg = count($scores) > 0 ? array_sum($scores) / count($scores) : 0;

        // Logistic-like probability: lower average = higher risk
        // Normalize: 75% average = threshold, below = at risk
        $probability = max(0, min(1, (75 - $avg) / 75));

        $atRisk    = $probability >= $this->riskThreshold;
        $riskLevel = match (true) {
            $probability >= 0.85 => 'Critical',
            $probability >= 0.70 => 'High',
            $probability >= 0.50 => 'Moderate',
            default              => 'Low',
        };

        return [
            'student_id'          => $studentId,
            'at_risk'             => $atRisk,
            'probability'         => round($probability, 4),
            'risk_level'          => $riskLevel,
            'contributing_factors' => [
                'quiz_avg'               => $features['quiz_avg'],
                'performance_task_score' => $features['performance_task_score'],
                'exam_score'             => $features['exam_score'],
                'historical_grade_trend' => $features['historical_grade_trend'],
            ],
            'input_features'      => $features,
            'recommendation'      => $atRisk
                ? 'Schedule remediation sessions and notify parents. Focus on improving exam and quiz performance.'
                : 'Student is performing satisfactorily. Continue monitoring.',
            'model_version'       => 'rule-based-1.0',
        ];
    }
}
