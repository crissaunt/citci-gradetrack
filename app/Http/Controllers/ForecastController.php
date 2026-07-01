<?php

namespace App\Http\Controllers;

use App\Models\Forecast;
use App\Models\Subject;
use App\Models\Grade;
use App\Models\GradeSummary;
use App\Models\Enrollment;
use App\Models\AcademicPeriod;
use App\Models\Notification;
use App\Services\ForecastService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ForecastController extends Controller
{
    public function __construct(private ForecastService $forecastService) {}

    /** Admin: view all at-risk forecasts across the school */
    public function adminIndex(Request $request)
    {
        $query = Forecast::with(['student', 'subject'])
            ->latest();

        if ($request->filled('risk_level')) {
            $threshold = match ($request->risk_level) {
                'critical' => 0.85,
                'high'     => 0.70,
                'moderate' => 0.50,
                default    => 0,
            };
            $query->where('probability', '>=', $threshold);
        }

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        $forecasts = $query->paginate(30)->withQueryString();
        $subjects = Subject::active()->orderBy('code')->get();

        return view('admin.forecasts.index', compact('forecasts', 'subjects'));
    }

    /** Instructor: view forecasts for a specific subject */
    public function instructorIndex(Subject $subject)
    {
        if ($subject->instructor_id !== Auth::id()) {
            abort(403);
        }

        // Group forecasts by quarter: null = whole semester, 1–4 = specific quarters
        $allForecasts = Forecast::with('student')
            ->where('subject_id', $subject->id)
            ->latest()
            ->get();

        // For display, keep only the most recent forecast per student per quarter
        $forecastsByQuarter = $allForecasts->groupBy(fn($f) => $f->quarter ?? 'whole');

        // Whole-semester forecasts (quarter IS NULL)
        $wholeForecasts = ($forecastsByQuarter['whole'] ?? collect())->unique('student_id');

        // Per-quarter forecasts
        $quarterForecasts = [];
        foreach ([1, 2, 3, 4] as $q) {
            $quarterForecasts[$q] = ($forecastsByQuarter[$q] ?? collect())->unique('student_id');
        }

        return view('instructor.forecasts', compact('subject', 'wholeForecasts', 'quarterForecasts'));
    }

    /** Run forecasting for all students in a subject */
    public function runForSubject(Request $request, Subject $subject)
    {
        if ($subject->instructor_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403);
        }

        $quarter = $request->input('quarter');
        $enrollments = Enrollment::where('subject_id', $subject->id)->get();
        $processed   = 0;

        foreach ($enrollments as $enrollment) {
            $result = $this->forecastService->predict($enrollment->student_id, $subject->id, $quarter);
            if ($result) {
                $this->storeAndNotify($enrollment->student_id, $subject, $result, $quarter);
                $processed++;
            }
        }

        return redirect()->route('instructor.forecasts.index', $subject)
            ->with('success', "Forecast run for {$processed} student(s).")
            ->with('active_quarter', $quarter);
    }

    /** Admin: run batch forecasting for all subjects */
    public function runBatch(Request $request)
    {
        $quarter = $request->input('quarter');
        $subjects = Subject::active()->get();
        $total    = 0;

        foreach ($subjects as $subject) {
            $enrollments = Enrollment::where('subject_id', $subject->id)->get();
            foreach ($enrollments as $enrollment) {
                $result = $this->forecastService->predict($enrollment->student_id, $subject->id, $quarter);
                if ($result) {
                    $this->storeAndNotify($enrollment->student_id, $subject, $result, $quarter);
                    $total++;
                }
            }
        }

        return redirect()->route('admin.forecasts.index')->with('success', "Batch forecast complete. {$total} predictions generated.");
    }

    // ── Helpers ────────────────────────────────────────────────────────────

    private function storeAndNotify(int $studentId, Subject $subject, array $result, ?int $quarter = null): void
    {
        Forecast::updateOrCreate(
            [
                'student_id'  => $studentId,
                'subject_id'  => $subject->id,
                'semester_id' => $subject->semester_id,
                'quarter'     => $quarter,
            ],
            [
                'probability'           => $result['probability'],
                'is_at_risk'            => $result['at_risk'],
                'feature_contributions' => $result['contributing_factors'] ?? [],
                'input_features'        => $result['input_features'] ?? [],
                'recommendation'        => $result['recommendation'] ?? null,
                'model_version'         => $result['model_version'] ?? '1.0',
            ]
        );

        // Send notification if at risk
        if ($result['at_risk']) {
            $risk = $result['risk_level'] ?? 'High';
            Notification::create([
                'user_id' => $studentId,
                'title'   => "⚠️ Academic Risk Alert — {$subject->code}",
                'message' => "You have been flagged as {$risk} risk in {$subject->name}. Please speak with your instructor.",
                'type'    => $result['probability'] >= 0.85 ? 'danger' : 'warning',
                'link'    => route('student.forecast'),
            ]);
        }
    }
}
