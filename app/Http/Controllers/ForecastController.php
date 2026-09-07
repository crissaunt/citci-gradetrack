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
        $mlServiceOnline = $this->forecastService->checkHealth();

        return view('admin.forecasts.index', compact('forecasts', 'subjects', 'mlServiceOnline'));
    }

    /** Dean: view at-risk forecasts across all departments in the Dean's college */
    public function deanIndex(Request $request)
    {
        $dean = auth()->user();
        $college = $dean->college ?? \App\Models\College::first();
        $departmentIds = $college ? $college->departments()->pluck('id')->toArray() : [];

        $query = Forecast::with(['student.department', 'subject'])
            ->whereHas('student', fn($q) => $q->whereIn('department_id', $departmentIds))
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

        if ($request->filled('department_id')) {
            $query->whereHas('student', fn($q) => $q->where('department_id', $request->department_id));
        }

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        $forecasts = $query->paginate(30)->withQueryString();
        $subjects = Subject::whereIn('department_id', $departmentIds)->active()->orderBy('code')->get();
        $departments = \App\Models\Department::whereIn('id', $departmentIds)->get();
        $mlServiceOnline = $this->forecastService->checkHealth();

        return view('dean.forecasts', compact('college', 'forecasts', 'subjects', 'departments', 'mlServiceOnline'));
    }

    /** Department Head: view at-risk forecasts within the Head's department */
    public function deptHeadIndex(Request $request)
    {
        $deptHead = auth()->user();
        $department = $deptHead->department ?? \App\Models\Department::first();
        $departmentId = $department?->id;

        $query = Forecast::with(['student', 'subject'])
            ->whereHas('student', fn($q) => $q->where('department_id', $departmentId))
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
        $subjects = Subject::where('department_id', $departmentId)->active()->orderBy('code')->get();
        $mlServiceOnline = $this->forecastService->checkHealth();

        return view('dept_head.forecasts', compact('department', 'forecasts', 'subjects', 'mlServiceOnline'));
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

        $mlServiceOnline = $this->forecastService->checkHealth();

        return view('instructor.forecasts', compact('subject', 'wholeForecasts', 'quarterForecasts', 'mlServiceOnline'));
    }

    /** Run forecasting for all students in a subject */
    public function runForSubject(Request $request, Subject $subject)
    {
        if ($subject->instructor_id !== Auth::id() && !Auth::user()->isAdmin()) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized access to this subject.'], 403);
            }
            abort(403);
        }

        if (!$this->forecastService->checkHealth()) {
            $msg = 'The Python Machine Learning Forecasting Service is not running. Please start the service (python app.py) on port 8001.';
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 503);
            }
            return redirect()->route('instructor.forecasts.index', $subject)->with('error', $msg);
        }

        $quarter = $request->input('quarter');
        $enrollments = Enrollment::where('subject_id', $subject->id)->get();
        $processed   = 0;

        try {
            foreach ($enrollments as $enrollment) {
                $result = $this->forecastService->predict($enrollment->student_id, $subject->id, $quarter);
                if ($result) {
                    $this->storeAndNotify($enrollment->student_id, $subject, $result, $quarter);
                    $processed++;
                }
            }
        } catch (\Exception $e) {
            $errorMsg = 'Forecasting failed: ' . $e->getMessage();
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $errorMsg], 500);
            }
            return redirect()->route('instructor.forecasts.index', $subject)->with('error', $errorMsg);
        }

        $successMsg = "Machine learning forecast generated for {$processed} student(s).";
        session()->flash('active_quarter', $quarter ?? 'whole');

        if ($request->wantsJson()) {
            return response()->json([
                'success'   => true,
                'message'   => $successMsg,
                'processed' => $processed,
                'quarter'   => $quarter,
            ]);
        }

        return redirect()->route('instructor.forecasts.index', $subject)
            ->with('success', $successMsg)
            ->with('active_quarter', $quarter);
    }

    /** Admin: run batch forecasting for all subjects */
    public function runBatch(Request $request)
    {
        if (!$this->forecastService->checkHealth()) {
            $msg = 'The Python Machine Learning Forecasting Service is not running. Please start the service (python app.py) on port 8001.';
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 503);
            }
            return redirect()->route('admin.forecasts.index')->with('error', $msg);
        }

        $quarter = $request->input('quarter');
        $subjects = Subject::active()->get();
        $total    = 0;

        try {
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
        } catch (\Exception $e) {
            $errorMsg = 'Batch forecasting failed: ' . $e->getMessage();
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $errorMsg], 500);
            }
            return redirect()->route('admin.forecasts.index')->with('error', $errorMsg);
        }

        $successMsg = "Batch forecast complete. {$total} predictions generated by the Machine Learning model.";

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $successMsg,
                'total'   => $total,
            ]);
        }

        return redirect()->route('admin.forecasts.index')->with('success', $successMsg);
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
