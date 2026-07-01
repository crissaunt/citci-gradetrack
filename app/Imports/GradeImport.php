<?php

namespace App\Imports;

use App\Models\Assessment;
use App\Models\Grade;
use App\Models\User;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class GradeImport implements ToCollection, WithHeadingRow
{
    public int $subjectId;
    public int $quarter;
    public int $imported = 0;
    public int $skipped = 0;
    public array $errors = [];
    private array $assessmentMap = [];
    private array $studentMap = [];

    public function __construct(int $subjectId, int $quarter)
    {
        $this->subjectId = $subjectId;
        $this->quarter = $quarter;

        $this->assessmentMap = Assessment::where('subject_id', $subjectId)
            ->where('quarter', $quarter)
            ->get()
            ->mapWithKeys(fn ($a) => [$a->name => $a])
            ->toArray();

        $enrollmentIds = \App\Models\Enrollment::where('subject_id', $subjectId)->pluck('student_id');
        $this->studentMap = User::whereIn('id', $enrollmentIds)
            ->get()
            ->mapWithKeys(function ($u) {
                $key = $u->student_id ?? $u->id;
                return [$key => $u->id];
            })
            ->toArray();
    }

    public function collection(Collection $rows)
    {
        $gradeData = [];

        foreach ($rows as $rowIndex => $row) {
            $studentKey = $this->findStudentKey($row);
            if (!$studentKey) {
                $this->errors[] = [
                    'row' => $rowIndex + 2,
                    'field' => 'Student ID',
                    'value' => $row['student_id'] ?? '',
                    'reason' => 'Unrecognised student ID or not enrolled.',
                ];
                continue;
            }

            $studentId = $this->studentMap[$studentKey];

            foreach ($row as $col => $value) {
                if ($col === 'student_name' || $col === 'student_id') {
                    continue;
                }

                if (!isset($this->assessmentMap[$col])) {
                    continue;
                }

                $assessment = $this->assessmentMap[$col];
                $score = $this->normalizeScore($value);

                if ($score === null) {
                    $this->skipped++;
                    continue;
                }

                if ($score > $assessment->total_score) {
                    $this->errors[] = [
                        'row' => $rowIndex + 2,
                        'field' => $col,
                        'value' => $value,
                        'reason' => "Score {$score} exceeds maximum {$assessment->total_score}.",
                    ];
                    $this->skipped++;
                    continue;
                }

                $gradeData[] = [
                    'student_id'    => $studentId,
                    'assessment_id' => $assessment->id,
                    'score'         => $score,
                ];
            }
        }

        if (!empty($gradeData)) {
            \Illuminate\Support\Facades\DB::transaction(function () use ($gradeData) {
                foreach ($gradeData as $entry) {
                    $existing = Grade::where('student_id', $entry['student_id'])
                        ->where('assessment_id', $entry['assessment_id'])
                        ->first();

                    if ($existing) {
                        $existing->update([
                            'score'      => $entry['score'],
                            'encoded_by' => auth()->id(),
                        ]);
                        $this->imported++;
                    } else {
                        Grade::create([
                            'student_id'    => $entry['student_id'],
                            'assessment_id' => $entry['assessment_id'],
                            'score'         => $entry['score'],
                            'encoded_by'    => auth()->id(),
                        ]);
                        $this->imported++;
                    }
                }
            });
        }
    }

    private function findStudentKey($row): ?string
    {
        $val = trim((string) ($row['student_id'] ?? $row['student_name'] ?? ''));
        if ($val === '') {
            return null;
        }
        return $val;
    }

    private function normalizeScore($value): ?float
    {
        $v = trim((string) $value);
        if ($v === '' || strcasecmp($v, 'N/A') === 0 || strcasecmp($v, 'NA') === 0) {
            return null;
        }
        $n = (float) $v;
        return $n >= 0 ? $n : null;
    }
}
