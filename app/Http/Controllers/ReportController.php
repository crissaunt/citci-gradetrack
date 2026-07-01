<?php

namespace App\Http\Controllers;

use App\Models\AssessmentCategory;
use App\Models\Enrollment;
use App\Models\Forecast;
use App\Models\Grade;
use App\Models\GradeSummary;
use App\Models\Subject;
use App\Services\GradingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PDF;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $reportTypes = [
            ['id' => 'gradebook_csv', 'label' => 'Gradebook Export', 'desc' => 'Full gradebook with assessment scores, initials, and quarterlies.', 'icon' => 'fas fa-file-csv', 'format' => 'CSV'],
            ['id' => 'forecast_csv', 'label' => 'Forecast Summary', 'desc' => 'At-risk classifications and probability scores for all students.', 'icon' => 'fas fa-brain', 'format' => 'CSV'],
            ['id' => 'grade_summary_pdf', 'label' => 'Grade Summary Report', 'desc' => 'Printable PDF of final grades, ratings, and passing status.', 'icon' => 'fas fa-file-pdf', 'format' => 'PDF'],
        ];

        if ($user->isAdmin()) {
            $subjects = Subject::active()->orderBy('code')->get();
        } elseif ($user->isInstructor()) {
            $subjects = $user->taughtSubjects()->active()->orderBy('code')->get();
        } else {
            $enrollments = Enrollment::with('subject')->where('student_id', $user->id)->get();
            $subjects = $enrollments->map(fn ($e) => $e->subject)->filter();
        }

        return view('reports.index', compact('reportTypes', 'subjects'));
    }

    public function export(Request $request, $type)
    {
        $user = Auth::user();
        $subjectId = $request->query('subject_id');

        if ($type === 'gradebook_csv') {
            return $this->exportGradebookCsv($user, $subjectId);
        }

        if ($type === 'forecast_csv') {
            return $this->exportForecastCsv($user, $subjectId);
        }

        if ($type === 'grade_summary_pdf') {
            return $this->exportGradeSummaryPdf($user, $subjectId);
        }

        return back()->with('error', 'Unknown report type.');
    }

    private function exportGradebookCsv($user, $subjectId)
    {
        if (! $subjectId) {
            return back()->with('error', 'Please select a subject.');
        }

        $subject = Subject::findOrFail($subjectId);
        if ($subject->instructor_id !== $user->id && ! $user->isAdmin()) {
            abort(403);
        }

        $categories = AssessmentCategory::with('assessments')
            ->where('subject_id', $subject->id)
            ->orderBy('sort_order')
            ->get();

        $enrollments = Enrollment::with('student')
            ->where('subject_id', $subject->id)
            ->get()
            ->sortBy('student.name');

        $allAssessmentIds = $categories->flatMap(fn ($c) => $c->assessments->pluck('id'));
        $grades = Grade::whereIn('assessment_id', $allAssessmentIds)->get()
            ->keyBy(fn ($g) => "{$g->student_id}_{$g->assessment_id}");

        $headers = ['Student Name', 'Student ID'];
        foreach ($categories as $cat) {
            foreach ($cat->assessments as $a) {
                $headers[] = "{$cat->name}: {$a->name} (/{$a->total_score})";
            }
        }
        $headers[] = 'Initial Grade';
        $headers[] = 'Quarterly Grade';
        $headers[] = 'Rating';
        $headers[] = 'Passed/Failed';

        $rows = [];
        foreach ($enrollments as $enrollment) {
            $row = [$enrollment->student->name, $enrollment->student->student_id ?? 'N/A'];

            foreach ($categories as $cat) {
                foreach ($cat->assessments as $a) {
                    $grade = $grades->get("{$enrollment->student_id}_{$a->id}");
                    $row[] = $grade ? $grade->score : '';
                }
            }

            $grading = app(GradingService::class);
            $summary = $grading->computeFullSummary($enrollment->student_id, $subject->id);

            $row[] = $summary['initial_grade'] ?? '—';
            $row[] = $summary['quarterly_grade'] ?? '—';
            $row[] = $summary['descriptive_rating'] ?? '—';
            $row[] = isset($summary['is_passing']) && $summary['is_passing'] ? 'Passed' : 'Failed';
            $rows[] = $row;
        }

        $filename = "gradebook_{$subject->code}_".date('Ymd').'.csv';
        $callback = function () use ($headers, $rows) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $headers);
            foreach ($rows as $row) {
                fputcsv($file, $row);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    private function exportForecastCsv($user, $subjectId)
    {
        $query = Forecast::with(['student', 'subject'])->latest();

        if ($user->isInstructor()) {
            $subjectIds = $user->taughtSubjects()->pluck('subjects.id');
            $query->whereIn('subject_id', $subjectIds);
        }

        if ($subjectId) {
            $query->where('subject_id', $subjectId);
        }

        $forecasts = $query->get();

        $headers = ['Student', 'Student ID', 'Subject', 'Risk Level', 'Probability', 'At Risk', 'Recommendation', 'Last Updated'];
        $rows = [];

        foreach ($forecasts as $f) {
            $rows[] = [
                $f->student?->name ?? 'N/A',
                $f->student?->student_id ?? 'N/A',
                $f->subject?->code ?? 'N/A',
                $f->risk_level,
                round($f->probability * 100).'%',
                $f->is_at_risk ? 'Yes' : 'No',
                $f->recommendation ?? '—',
                $f->updated_at?->format('Y-m-d H:i') ?? '—',
            ];
        }

        $filename = 'forecasts_'.date('Ymd').'.csv';
        $callback = function () use ($headers, $rows) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $headers);
            foreach ($rows as $row) {
                fputcsv($file, $row);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    private function exportGradeSummaryPdf($user, $subjectId)
    {
        if (! $subjectId) {
            return back()->with('error', 'Please select a subject.');
        }

        $subject = Subject::findOrFail($subjectId);
        if ($subject->instructor_id !== $user->id && ! $user->isAdmin() && ! $user->isStudent()) {
            abort(403);
        }

        $enrollments = Enrollment::with('student')
            ->where('subject_id', $subject->id)
            ->get()
            ->sortBy('student.name');

        $studentIds = $enrollments->pluck('student_id');
        $summaries = GradeSummary::where('subject_id', $subject->id)
            ->whereIn('student_id', $studentIds)
            ->get()
            ->groupBy('student_id');

        $data = [
            'subject' => $subject,
            'enrollments' => $enrollments,
            'summaries' => $summaries,
            'generatedAt' => now()->format('F d, Y g:i A'),
        ];

        $pdf = PDF::loadView('reports.pdf.grade-summary', $data);
        $filename = "grade_summary_{$subject->code}_".date('Ymd').'.pdf';

        return $pdf->download($filename);
    }
}
