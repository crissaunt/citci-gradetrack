<?php

namespace App\Services;

use App\Models\AssessmentCategory;
use App\Models\Grade;

/**
 * GradingService
 *
 * Implements the official DepEd K-12 grading formula:
 *   Step 1 — Percentage Score (PS) = (Earned / Total) × 100 per category
 *   Step 2 — Weighted Score = PS × Category Weight (e.g. 0.40 for 40%)
 *   Step 3 — Initial Grade = Σ Weighted Scores
 *   Step 4 — Quarterly Grade = transmute(Initial Grade) via DepEd table
 *   Passing condition: Quarterly Grade ≥ 75
 */
class GradingService
{
    // ─────────────────────────────────────────────────────────────────────────
    //  Grade Computation
    // ─────────────────────────────────────────────────────────────────────────

    /**
     * Compute Initial Grade (pre-transmutation) for a student in a subject.
     * If $quarter is specified, computes only for that quarter.
     * If $quarter is null, computes the overall average across all quarters.
     *
     * @param  int  $studentId
     * @param  int  $subjectId
     * @param  int|null  $quarter
     * @return array{initial_grade: float, category_scores: array, has_grades: bool}
     */
    public function computeInitialGrade(int $studentId, int $subjectId, ?int $quarter = null): array
    {
        // If quarter is null, we average the quarterly grades of active quarters.
        // We will handle that in computeFullSummary. For this method, if quarter is null,
        // we'll default to computing the overall average of all assessments across all quarters.
        $categories = AssessmentCategory::with(['assessments' => function ($q) use ($quarter) {
            if ($quarter !== null) {
                $q->where('quarter', $quarter);
            }
            $q->orderBy('sort_order');
        }])
        ->where('subject_id', $subjectId)
        ->get();

        $totalWeighted   = 0.0;
        $categoryScores  = [];
        $hasAnyGrade     = false;

        foreach ($categories as $category) {
            $assessmentIds = $category->assessments->pluck('id');
            if ($assessmentIds->isEmpty()) continue;

            $grades = Grade::where('student_id', $studentId)
                ->whereIn('assessment_id', $assessmentIds)
                ->get();

            if ($grades->isEmpty()) continue;
            $hasAnyGrade = true;

            // Step 1 — Percentage Score
            $totalPossible = $category->assessments->sum('total_score');
            $earned        = $grades->sum('score');
            $ps            = $totalPossible > 0 ? ($earned / $totalPossible) * 100 : 0;

            // Step 2 — Weighted Score
            $weighted = $ps * ($category->weight / 100);
            $totalWeighted += $weighted;

            $categoryScores[$category->type] = [
                'name'      => $category->name,
                'weight'    => (float) $category->weight,
                'ps'        => round($ps, 2),
                'weighted'  => round($weighted, 2),
            ];
        }

        return [
            'initial_grade'   => round($totalWeighted, 2),
            'category_scores' => $categoryScores,
            'has_grades'      => $hasAnyGrade,
        ];
    }

    // ─────────────────────────────────────────────────────────────────────────
    //  DepEd Transmutation Table (Official K-12)
    //  Source: DepEd Order No. 8, s. 2015
    //  Maps Initial Grade ranges → Quarterly Grade (integer 60–100)
    // ─────────────────────────────────────────────────────────────────────────

    /**
     * Convert an Initial Grade (0–100) to the official DepEd Quarterly Grade
     * using the standard transmutation table.
     *
     * @param  float  $initialGrade
     * @return int    Quarterly Grade (60–100)
     */
    public function transmute(float $initialGrade): int
    {
        // Each entry: [minimum_initial_grade, quarterly_grade]
        // Sorted descending by threshold so first match wins.
        $table = [
            [100.00, 100],
            [98.40,   99],
            [96.80,   98],
            [95.20,   97],
            [93.60,   96],
            [92.00,   95],
            [90.40,   94],
            [88.80,   93],
            [87.20,   92],
            [85.60,   91],
            [84.00,   90],
            [82.40,   89],
            [80.80,   88],
            [79.20,   87],
            [77.60,   86],
            [76.00,   85],
            [74.40,   84],
            [72.80,   83],
            [71.20,   82],
            [69.60,   81],
            [68.00,   80],
            [66.40,   79],
            [64.80,   78],
            [63.20,   77],
            [61.60,   76],
            [60.00,   75],
            [56.00,   74],
            [52.00,   73],
            [48.00,   72],
            [44.00,   71],
            [40.00,   70],
            [36.00,   69],
            [32.00,   68],
            [28.00,   67],
            [24.00,   66],
            [20.00,   65],
            [16.00,   64],
            [12.00,   63],
            [8.00,    62],
            [4.00,    61],
            [0.00,    60],
        ];

        foreach ($table as [$min, $qg]) {
            if ($initialGrade >= $min) {
                return $qg;
            }
        }

        return 60; // Minimum
    }

    // ─────────────────────────────────────────────────────────────────────────
    //  Passing & Descriptive Equivalent
    // ─────────────────────────────────────────────────────────────────────────

    /**
     * Returns true if the Quarterly Grade is a passing grade (≥ 75).
     */
    public function isPassing(int $quarterlyGrade): bool
    {
        return $quarterlyGrade >= 75;
    }

    /**
     * Returns the DepEd Descriptive Rating for a given Quarterly Grade.
     * Source: DepEd Order No. 8, s. 2015
     */
    public function getDescriptiveRating(int $quarterlyGrade): string
    {
        return match(true) {
            $quarterlyGrade >= 90 => 'Outstanding',
            $quarterlyGrade >= 85 => 'Very Satisfactory',
            $quarterlyGrade >= 80 => 'Satisfactory',
            $quarterlyGrade >= 75 => 'Fairly Satisfactory',
            default               => 'Did Not Meet Expectations',
        };
    }

    /**
     * Full summary for a student in a subject.
     *
     * Returns initial_grade, quarterly_grade, descriptive_rating, is_passing,
     * and the per-category breakdown.
     *
     * @param  int  $studentId
     * @param  int  $subjectId
     * @param  int|null  $quarter
     * @return array{
     *   initial_grade: float,
     *   quarterly_grade: int,
     *   descriptive_rating: string,
     *   is_passing: bool,
     *   category_scores: array,
     *   has_grades: bool
     * }
     */
    public function computeFullSummary(int $studentId, int $subjectId, ?int $quarter = null): array
    {
        if ($quarter !== null) {
            $computed       = $this->computeInitialGrade($studentId, $subjectId, $quarter);
            $quarterlyGrade = $this->transmute($computed['initial_grade']);
            $isPassing      = $this->isPassing($quarterlyGrade);
            $descriptive    = $this->getDescriptiveRating($quarterlyGrade);

            return array_merge($computed, [
                'quarterly_grade'    => $quarterlyGrade,
                'descriptive_rating' => $descriptive,
                'is_passing'         => $isPassing,
            ]);
        }

        // Compute overall final semester grade (average of Q1, Q2, Q3, Q4)
        $qGrades = [];
        $iGrades = [];
        $hasAny  = false;
        
        for ($q = 1; $q <= 4; $q++) {
            $qSummary = $this->computeFullSummary($studentId, $subjectId, $q);
            if ($qSummary['has_grades']) {
                $qGrades[] = $qSummary['quarterly_grade'];
                $iGrades[] = $qSummary['initial_grade'];
                $hasAny = true;
            }
        }

        if (!$hasAny) {
            return [
                'initial_grade'      => 0.0,
                'quarterly_grade'    => 60,
                'descriptive_rating' => 'Did Not Meet Expectations',
                'is_passing'         => false,
                'category_scores'    => [],
                'has_grades'         => false,
            ];
        }

        $avgInitial   = round(array_sum($iGrades) / count($iGrades), 2);
        // Note: DepEd quarterly grades are integers. The Final Grade can be rounded to the nearest integer.
        $avgQuarterly = (int) round(array_sum($qGrades) / count($qGrades));
        $isPassing    = $this->isPassing($avgQuarterly);
        $descriptive  = $this->getDescriptiveRating($avgQuarterly);

        return [
            'initial_grade'      => $avgInitial,
            'quarterly_grade'    => $avgQuarterly,
            'descriptive_rating' => $descriptive,
            'is_passing'         => $isPassing,
            'category_scores'    => [], // Combined scores not applicable at semester level
            'has_grades'         => true,
        ];
    }
}
