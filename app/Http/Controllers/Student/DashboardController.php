<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\AssessmentCategory;
use App\Models\Enrollment;
use App\Models\Forecast;
use App\Models\Grade;
use App\Models\GradeSummary;
use App\Models\Subject;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $student = Auth::user();

        // Get enrolled subjects this semester
        $enrollments = Enrollment::with(['subject.instructor', 'subject.semester'])
            ->where('student_id', $student->id)
            ->get();

        $subjects = $enrollments->map(fn ($e) => $e->subject)->filter();

        // Get semester final grade summaries (quarter is null)
        $gradeSummaries = GradeSummary::with('subject')
            ->where('student_id', $student->id)
            ->whereNull('quarter')
            ->get()
            ->keyBy('subject_id');

        // Get latest forecast per subject
        $forecasts = Forecast::where('student_id', $student->id)
            ->latest()
            ->get()
            ->unique('subject_id')
            ->keyBy('subject_id');

        // Overall GWA from semester final summaries
        $gwa = $gradeSummaries->where('is_passing', true)->avg('final_grade');

        return view('student.dashboard', compact(
            'student', 'subjects', 'gradeSummaries', 'forecasts', 'gwa'
        ));
    }

    public function subjectGrades(Subject $subject)
    {
        $student = Auth::user();

        // Ensure student is enrolled
        $enrolled = Enrollment::where('student_id', $student->id)
            ->where('subject_id', $subject->id)
            ->exists();

        if (! $enrolled) {
            abort(403, 'You are not enrolled in this subject.');
        }

        $categories = AssessmentCategory::with(['assessments.grades' => function ($q) use ($student) {
            $q->where('student_id', $student->id);
        }])
            ->where('subject_id', $subject->id)
            ->orderBy('sort_order')
            ->get();

        // Load all grade summaries for this subject (Q1, Q2, Q3, Q4, and Semester Final)
        $summaries = GradeSummary::where('student_id', $student->id)
            ->where('subject_id', $subject->id)
            ->get()
            ->keyBy(function ($item) {
                return $item->quarter ?? 'final';
            });

        $forecast = Forecast::where('student_id', $student->id)
            ->where('subject_id', $subject->id)
            ->latest()
            ->first();

        $forecastsByQuarter = Forecast::where('student_id', $student->id)
            ->where('subject_id', $subject->id)
            ->get()
            ->groupBy(function ($item) {
                return $item->quarter ?? 'final';
            })
            ->map(function ($items) {
                return $items->sortByDesc('created_at')->first();
            });

        return view('student.subject-grades', compact('subject', 'categories', 'summaries', 'forecast', 'forecastsByQuarter'));
    }

    public function forecast()
    {
        $student = Auth::user();

        $forecasts = Forecast::with(['subject.instructor'])
            ->where('student_id', $student->id)
            ->latest()
            ->get()
            ->unique('subject_id');

        return view('student.forecast', compact('forecasts'));
    }

    public function profile()
    {
        $student = Auth::user();

        $enrollments = Enrollment::with(['subject.instructor', 'subject.semester'])
            ->where('student_id', $student->id)
            ->get();

        $subjects = $enrollments->map(fn ($e) => $e->subject)->filter();

        $gradeSummaries = GradeSummary::where('student_id', $student->id)
            ->get()
            ->groupBy('subject_id')
            ->map(fn ($items) => $items->keyBy(fn ($s) => $s->quarter ?? 'final'));

        $forecasts = Forecast::where('student_id', $student->id)
            ->orderBy('created_at')
            ->get()
            ->groupBy('subject_id')
            ->map(fn ($items) => $items->values());

        $latestForecasts = Forecast::where('student_id', $student->id)
            ->latest()
            ->get()
            ->unique('subject_id')
            ->keyBy('subject_id');

        $gwa = GradeSummary::where('student_id', $student->id)
            ->whereNull('quarter')
            ->where('is_passing', true)
            ->avg('final_grade');

        $atRiskCount = $latestForecasts->where('is_at_risk', true)->count();

        return view('student.profile', compact(
            'student', 'subjects', 'gradeSummaries', 'forecasts', 'latestForecasts', 'gwa', 'atRiskCount'
        ));
    }
}
