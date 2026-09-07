<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Imports\GradeImport;
use App\Models\Assessment;
use App\Models\AssessmentCategory;
use App\Models\AuditLog;
use App\Models\Enrollment;
use App\Models\Grade;
use App\Models\GradeSummary;
use App\Models\Subject;
use App\Models\User;
use App\Services\GradingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Excel;
use Maatwebsite\Excel\Writer\ExcelWriter7;

class GradebookController extends Controller
{
    public function __construct(private GradingService $grading) {}

    /**
     * Generate and stream an Excel template for grade import.
     */
    public function template(Subject $subject, Request $request)
    {
        $this->authorizeSubject($subject);

        $selectedQuarter = $request->query('quarter', '1');

        $categories = AssessmentCategory::with(['assessments' => function ($q) use ($selectedQuarter) {
            if ($selectedQuarter !== 'final') {
                $q->where('quarter', (int) $selectedQuarter);
            }
            $q->orderBy('sort_order');
        }])->where('subject_id', $subject->id)->orderBy('sort_order')->get();

        $enrollments = Enrollment::with('student')->where('subject_id', $subject->id)->get()->sortBy('student.name');

        $headers = ['Student Name', 'Student ID'];
        foreach ($categories as $cat) {
            foreach ($cat->assessments as $a) {
                $headers[] = "{$cat->name}: {$a->name} (/{$a->total_score})";
            }
        }

        $rows = [];
        foreach ($enrollments as $enrollment) {
            $row = [$enrollment->student->name, $enrollment->student->student_id ?? $enrollment->student->id];
            foreach ($categories as $cat) {
                foreach ($cat->assessments as $a) {
                    $row[] = '';
                }
            }
            $rows[] = $row;
        }

        $excel = Excel::new('xlsx');

        $excel->sheet('Grades', function (ExcelWriter7 $sheet) use ($headers, $rows) {
            $sheet->appendRow($headers);
            foreach ($rows as $row) {
                $sheet->appendRow($row);
            }
        });

        $excel->sheet('Instructions', function (ExcelWriter7 $sheet) {
            $instructions = [
                ['Grade Import Instructions'],
                [''],
                ['1. Only edit cells under student rows.'],
                ['2. Leave a cell empty to leave the grade unchanged.'],
                ['3. Do NOT add or remove columns or rows.'],
                ['4. Scores must be numeric and must not exceed the maximum shown in the header.'],
                ['5. Student ID must match an enrolled student ID.'],
                ['6. Save as .xlsx and upload using Import Excel.'],
            ];
            foreach ($instructions as $line) {
                $sheet->appendRow($line);
            }
        });

        $filename = "gradebook_{$subject->code}_q{$selectedQuarter}_".date('Ymd').'.xlsx';

        return $excel->download($filename);
    }

    /**
     * Import grades from uploaded Excel file.
     */
    public function import(Request $request, Subject $subject)
    {
        $this->authorizeSubject($subject);

        $selectedQuarter = $request->query('quarter', '1');

        $request->validate([
            'excel_file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:5120'],
        ]);

        $file = $request->file('excel_file');

        $import = new GradeImport($subject->id, (int) $selectedQuarter);

        try {
            Excel::import($import, $file);
        } catch (\Throwable $e) {
            return back()->with('import_error', 'Import failed: '.$e->getMessage());
        }

        return back()->with('import_result', [
            'imported' => $import->imported,
            'skipped' => $import->skipped,
            'errors' => $import->errors,
        ]);
    }

    /**
     * Display the gradebook for a subject.
     */
    public function show(Subject $subject, Request $request)
    {
        $this->authorizeSubject($subject);

        $selectedQuarter = $request->query('quarter', '1');

        $categories = AssessmentCategory::with(['assessments' => function ($q) use ($selectedQuarter) {
            if ($selectedQuarter !== 'final') {
                $q->where('quarter', (int) $selectedQuarter);
            }
            $q->orderBy('sort_order');
        }])
            ->where('subject_id', $subject->id)
            ->orderBy('sort_order')
            ->get();

        $enrollments = Enrollment::with('student')
            ->where('subject_id', $subject->id)
            ->get()
            ->sortBy('student.name');

        $allAssessmentIds = $categories->flatMap(fn ($c) => $c->assessments->pluck('id'));

        // Load all grades for this subject at once (efficient)
        $grades = Grade::whereIn('assessment_id', $allAssessmentIds)
            ->whereIn('student_id', $enrollments->pluck('student_id'))
            ->get()
            ->keyBy(fn ($g) => "{$g->student_id}_{$g->assessment_id}");

        // Load grade summaries
        if ($selectedQuarter === 'final') {
            $summaries = GradeSummary::where('subject_id', $subject->id)
                ->whereIn('student_id', $enrollments->pluck('student_id'))
                ->get()
                ->groupBy('student_id');
        } else {
            $summaries = GradeSummary::where('subject_id', $subject->id)
                ->where('quarter', (int) $selectedQuarter)
                ->whereIn('student_id', $enrollments->pluck('student_id'))
                ->get()
                ->keyBy('student_id');
        }

        $mlServiceOnline = app(\App\Services\ForecastService::class)->checkHealth();
        return view('instructor.gradebook', compact(
            'subject', 'categories', 'enrollments', 'grades', 'summaries', 'selectedQuarter', 'mlServiceOnline'
        ));
    }

    /**
     * Batch save grades (array of student_id → assessment_id → score).
     */
    public function store(Request $request, Subject $subject)
    {
        $this->authorizeSubject($subject);

        $request->validate([
            'grades' => ['required', 'array'],
            'grades.*.student_id' => ['required', 'exists:users,id'],
            'grades.*.assessment_id' => ['required', 'exists:assessments,id'],
            'grades.*.score' => ['required', 'numeric', 'min:0'],
        ]);

        DB::transaction(function () use ($request) {
            foreach ($request->grades as $entry) {
                $assessment = Assessment::find($entry['assessment_id']);

                // Validate score does not exceed max
                if ($entry['score'] > $assessment->total_score) {
                    abort(422, "Score for {$assessment->name} exceeds maximum of {$assessment->total_score}.");
                }

                $existing = Grade::where('student_id', $entry['student_id'])
                    ->where('assessment_id', $entry['assessment_id'])
                    ->first();

                if ($existing) {
                    $old = $existing->score;
                    $existing->update(['score' => $entry['score'], 'encoded_by' => Auth::id()]);
                    $this->auditLog('UPDATE', $existing->id, $old, $entry['score']);
                } else {
                    $grade = Grade::create([
                        'student_id' => $entry['student_id'],
                        'assessment_id' => $entry['assessment_id'],
                        'score' => $entry['score'],
                        'encoded_by' => Auth::id(),
                    ]);
                    $this->auditLog('CREATE', $grade->id, null, $entry['score']);
                }
            }
        });

        return response()->json(['message' => 'Grades saved successfully.']);
    }

    /**
     * Update a single grade entry.
     */
    public function update(Request $request, Grade $grade)
    {
        $request->validate(['score' => ['required', 'numeric', 'min:0']]);

        $assessment = $grade->assessment;
        if ($request->score > $assessment->total_score) {
            return back()->withErrors(['score' => "Score exceeds maximum of {$assessment->total_score}."]);
        }

        $old = $grade->score;
        $grade->update(['score' => $request->score, 'encoded_by' => Auth::id()]);
        $this->auditLog('UPDATE', $grade->id, $old, $request->score, $request->reason);

        return back()->with('success', 'Grade updated.');
    }

    /**
     * Compute and store GradeSummary for all students in a subject.
     * Uses the official DepEd K-12 grading formula (DepEd Order No. 8, s. 2015):
     *   PS per category → weighted Initial Grade → transmuted Quarterly Grade
     *   Semester Final Grade = average of Q1-Q4 transmuted grades
     */
    public function computeSummaries(Subject $subject)
    {
        $this->authorizeSubject($subject);

        $enrollments = Enrollment::where('subject_id', $subject->id)->get();

        foreach ($enrollments as $enrollment) {
            foreach ([1, 2, 3, 4, null] as $quarter) {
                $summary = $this->grading->computeFullSummary(
                    $enrollment->student_id,
                    $subject->id,
                    $quarter
                );

                if (! $summary['has_grades']) {
                    // Clean up any stale summary records for this quarter
                    GradeSummary::where([
                        'student_id' => $enrollment->student_id,
                        'subject_id' => $subject->id,
                        'semester_id' => $subject->semester_id,
                        'quarter' => $quarter,
                    ])->delete();

                    continue;
                }

                GradeSummary::updateOrCreate(
                    [
                        'student_id' => $enrollment->student_id,
                        'subject_id' => $subject->id,
                        'semester_id' => $subject->semester_id,
                        'quarter' => $quarter,
                    ],
                    [
                        // weighted_average stores the Initial Grade (pre-transmutation) or overall avg initial grade
                        'weighted_average' => $summary['initial_grade'],
                        // final_grade stores the official Quarterly/Semester Grade (0-100 DepEd scale)
                        'final_grade' => $summary['quarterly_grade'],
                        'grade_equivalent' => $summary['descriptive_rating'],
                        'is_passing' => $summary['is_passing'],
                    ]
                );
            }
        }

        return back()->with('success', 'Grade summaries computed for Q1-Q4 and Semester Final.');
    }

    /**
     * Export gradebook as CSV.
     */
    public function export(Subject $subject)
    {
        $this->authorizeSubject($subject);

        $categories = AssessmentCategory::with('assessments')->where('subject_id', $subject->id)->orderBy('sort_order')->get();
        $enrollments = Enrollment::with('student')->where('subject_id', $subject->id)->get()->sortBy('student.name');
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
        $headers[] = 'Quarterly Grade (DepEd)';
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

            $summary = $this->grading->computeFullSummary(
                $enrollment->student_id,
                $subject->id
            );

            $row[] = $summary['initial_grade'];
            $row[] = $summary['quarterly_grade'];
            $row[] = $summary['descriptive_rating'];
            $row[] = $summary['is_passing'] ? 'Passed' : 'Failed';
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

    // ── Student Profile Drill-down ─────────────────────────────────────────

    public function studentProfile(User $student)
    {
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

        return view('instructor.student-profile', compact(
            'student', 'subjects', 'gradeSummaries', 'forecasts', 'latestForecasts', 'gwa', 'atRiskCount'
        ));
    }

    // ── Helpers ───────────────────────────────────────────────────────────

    private function authorizeSubject(Subject $subject): void
    {
        if ($subject->instructor_id !== Auth::id() && ! Auth::user()->isAdmin()) {
            abort(403, 'You are not authorized to access this gradebook.');
        }
    }

    private function auditLog(string $action, int $gradeId, $old, $new, ?string $reason = null): void
    {
        AuditLog::log(
            $action,
            'Grade',
            $gradeId,
            $old !== null ? ['score' => $old, 'reason' => $reason] : null,
            ['score' => $new],
        );
    }
}
