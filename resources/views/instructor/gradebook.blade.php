@extends('layouts.app')

@section('title', $subject->code . ' Gradebook')
@section('page-title', $subject->code . ' Gradebook')
@section('page-subtitle', '— ' . $subject->name)

@push('styles')
<style>
    .gradebook-table { font-size: 13px; }
    .gradebook-table th, .gradebook-table td { padding: 10px 12px; white-space: nowrap; }
    .gradebook-table .category-header {
        background: var(--muted);
        color: var(--text-secondary);
        text-align: center;
        font-weight: 700;
        letter-spacing: 0.04em;
        font-size: 12px;
        padding: 12px 10px;
    }
    .gradebook-table .assessment-header { background: var(--bg-card); color: var(--text-muted); }
    .grade-input {
        width: 72px;
        background: var(--bg-card);
        border: 1px solid var(--border-strong);
        border-radius: var(--radius-sm);
        padding: 6px 8px;
        font-size: 13.5px;
        font-weight: 600;
        color: var(--text);
        text-align: center;
        font-family: inherit;
        outline: none;
        transition: border-color 0.15s, box-shadow 0.15s, background 0.15s;
    }
    .grade-input:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(0,82,255,0.12); background: var(--bg-card); }
    .grade-input.modified { border-color: var(--warning); background: var(--warning-bg); }
    .grade-input.saved { border-color: var(--success); background: var(--success-bg); animation: flash 0.6s ease; }
    @keyframes flash { 0%,100% { background: var(--bg-card); } 50% { background: var(--success-bg); } }
    .student-name-cell {
        position: sticky;
        left: 0;
        background: var(--bg-card);
        z-index: 2;
        min-width: 190px;
        border-right: 1px solid var(--border);
        font-weight: 600;
    }
    .student-name-cell .muted { font-size: 12px; color: var(--text-muted); font-weight: 500; }
    .save-bar {
        position: fixed;
        bottom: 24px;
        right: 24px;
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 14px 20px;
        display: flex;
        align-items: center;
        gap: 14px;
        box-shadow: var(--shadow-xl);
        z-index: 200;
        transition: all 0.3s ease;
        transform: translateY(80px);
        opacity: 0;
    }
    .save-bar.visible { transform: translateY(0); opacity: 1; }
    .final-grade-cell { font-weight: 700; text-align: center; }
    .tab-link {
        padding: 10px 18px;
        text-decoration: none;
        font-weight: 600;
        color: var(--text-muted);
        border-bottom: 2px solid transparent;
        transition: all 0.2s;
        font-size: 13.5px;
        border-radius: var(--radius-sm) var(--radius-sm) 0 0;
    }
    .tab-link:hover { color: var(--text); background: var(--bg-card-alt); }
    .tab-link.active { color: var(--primary); border-bottom-color: var(--primary); background: rgba(30,58,95,0.04); }
    .action-toolbar {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .toolbar-group {
        display: flex;
        align-items: center;
        gap: 8px;
        padding-right: 12px;
        border-right: 1px solid var(--border);
    }
    .toolbar-group:last-child { border-right: none; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div>
        <div class="breadcrumb">
            <a href="{{ route('instructor.dashboard') }}">Dashboard</a>
            <i class="fas fa-chevron-right" style="font-size:9px;"></i>
            <span>{{ $subject->code }}</span>
        </div>
        <h1>{{ $subject->code }} — Gradebook</h1>
        <p>{{ $subject->name }} · Instructor: {{ $subject->instructor?->name }}</p>
    </div>
    <div class="action-toolbar">
        <div class="toolbar-group">
            <a href="{{ route('instructor.gradebook.import-template', [$subject, 'quarter' => $selectedQuarter]) }}" class="btn btn-outline btn-sm">
                <i class="fas fa-file-excel"></i> Template
            </a>
            <form action="{{ route('instructor.gradebook.import', [$subject, 'quarter' => $selectedQuarter]) }}" method="POST" enctype="multipart/form-data" style="display:inline;" id="import-form">
                @csrf
                <input type="file" name="excel_file" accept=".xlsx,.xls,.csv" required style="display:none;" id="import-file-input">
                <button type="button" class="btn btn-outline btn-sm" onclick="document.getElementById('import-file-input').click();">
                    <i class="fas fa-upload"></i> Import
                </button>
                <button type="submit" class="btn btn-primary btn-sm hidden" id="import-submit">
                    <i class="fas fa-check"></i> Upload
                </button>
            </form>
            <a href="{{ route('instructor.gradebook.export', $subject) }}" class="btn btn-outline btn-sm">
                <i class="fas fa-download"></i> Export
            </a>
        </div>
        <div class="toolbar-group">
            <form action="{{ route('instructor.gradebook.compute-summaries', $subject) }}" method="POST" style="display:inline;" onsubmit="return confirm('Compute/update grade summaries for all students?')">
                @csrf
                <button type="submit" class="btn btn-outline btn-sm">
                    <i class="fas fa-calculator"></i> Compute Summaries
                </button>
            </form>
            <a href="{{ route('instructor.forecasts.index', $subject) }}" class="btn btn-outline btn-sm">
                <i class="fas fa-brain"></i> Forecasts
            </a>
        </div>
        <div class="toolbar-group">
            <form action="{{ route('instructor.forecasts.run', $subject) }}" method="POST" style="display:inline;" onsubmit="return confirm('Run AI forecast for this class?')">
                @csrf
                <button type="submit" class="btn btn-warning btn-sm">
                    <i class="fas fa-bolt"></i> Run Forecast
                </button>
            </form>
        </div>
    </div>
</div>

{{-- Quarter Tab Navigation --}}
<div class="tabs-container">
    <a href="{{ route('instructor.gradebook.show', [$subject, 'quarter' => 1]) }}" class="tab-link {{ $selectedQuarter == '1' ? 'active' : '' }}">1st Quarter</a>
    <a href="{{ route('instructor.gradebook.show', [$subject, 'quarter' => 2]) }}" class="tab-link {{ $selectedQuarter == '2' ? 'active' : '' }}">2nd Quarter</a>
    <a href="{{ route('instructor.gradebook.show', [$subject, 'quarter' => 3]) }}" class="tab-link {{ $selectedQuarter == '3' ? 'active' : '' }}">3rd Quarter</a>
    <a href="{{ route('instructor.gradebook.show', [$subject, 'quarter' => 4]) }}" class="tab-link {{ $selectedQuarter == '4' ? 'active' : '' }}">4th Quarter</a>
    <a href="{{ route('instructor.gradebook.show', [$subject, 'quarter' => 'final']) }}" class="tab-link {{ $selectedQuarter == 'final' ? 'active' : '' }}">Semester Final</a>
</div>

{{-- Add Assessment Panel (Hidden on Semester Final tab) --}}
@if($selectedQuarter !== 'final')
<div class="card mb-4" style="margin-bottom:16px;" id="add-assessment-panel">
    <div class="card-header" style="cursor:pointer;" onclick="document.getElementById('add-assessment-form').classList.toggle('hidden')">
        <div class="card-title"><i class="fas fa-plus" style="margin-right:6px;color:var(--primary);"></i>Add Assessment</div>
        <i class="fas fa-chevron-down text-muted"></i>
    </div>
    <form action="{{ route('instructor.subjects.assessments.store', $subject) }}" method="POST" id="add-assessment-form" class="hidden" style="margin-top:12px;">
        @csrf
        <div style="display: flex; align-items: flex-end; gap: 12px; flex-wrap: wrap;">
            <div class="form-group" style="flex:1;min-width:160px;margin:0;">
                <label class="form-label">Category</label>
                <select name="assessment_category_id" class="form-control" required>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group" style="flex:2;min-width:180px;margin:0;">
                <label class="form-label">Assessment Name</label>
                <input type="text" name="name" class="form-control" required placeholder="e.g. Quiz 1">
            </div>
            <div class="form-group" style="flex:1;min-width:100px;margin:0;">
                <label class="form-label">Total Score</label>
                <input type="number" name="total_score" class="form-control" required min="1" placeholder="e.g. 50">
            </div>
            <div class="form-group" style="flex:1;min-width:130px;margin:0;">
                <label class="form-label">Quarter</label>
                <select name="quarter" class="form-control" required>
                    <option value="1" {{ $selectedQuarter == 1 ? 'selected' : '' }}>1st Quarter</option>
                    <option value="2" {{ $selectedQuarter == 2 ? 'selected' : '' }}>2nd Quarter</option>
                    <option value="3" {{ $selectedQuarter == 3 ? 'selected' : '' }}>3rd Quarter</option>
                    <option value="4" {{ $selectedQuarter == 4 ? 'selected' : '' }}>4th Quarter</option>
                </select>
            </div>
            <div class="form-group" style="flex:1;min-width:140px;margin:0;">
                <label class="form-label">Date Given</label>
                <input type="date" name="date_given" class="form-control" value="{{ date('Y-m-d') }}">
            </div>
            <div style="padding-bottom:0; display: flex; align-items: flex-end;">
                <button type="submit" class="btn btn-primary btn-sm" style="height:38px;"><i class="fas fa-plus"></i> Add</button>
            </div>
        </div>
    </form>
</div>
@endif

@if(session('import_result'))
@php $result = session('import_result'); @endphp
<div class="card mb-4" style="margin-bottom:16px;padding:16px 18px;">
    <div class="card-title">Import Result</div>
    <div style="margin-top:8px;font-size:13px;">
        <strong>{{ $result['imported'] }}</strong> imported,
        <strong>{{ $result['skipped'] }}</strong> skipped.
    </div>
    @if(!empty($result['errors']))
    <div style="margin-top:10px;max-height:260px;overflow:auto;">
        <table class="gradebook-table" style="width:100%;">
            <thead><tr><th>Row</th><th>Field</th><th>Value</th><th>Reason</th></tr></thead>
            <tbody>
                @foreach($result['errors'] as $err)
                <tr><td>{{ $err['row'] }}</td><td>{{ $err['field'] }}</td><td>{{ $err['value'] }}</td><td style="color:var(--danger);">{{ $err['reason'] }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
    <button type="button" class="btn btn-outline btn-sm" style="margin-top:10px;" onclick="this.parentElement.remove();">Dismiss</button>
</div>
@endif

@if(session('import_error'))
<div class="card mb-4" style="margin-bottom:16px;padding:16px 18px;border-color:rgba(220,38,38,0.4);">
    <div style="color:var(--danger);font-weight:600;">{{ session('import_error') }}</div>
    <button type="button" class="btn btn-outline btn-sm" style="margin-top:10px;" onclick="this.parentElement.remove();">Dismiss</button>
</div>
@endif

@if($enrollments->isEmpty())
<div class="card" style="text-align:center;padding:48px;">
    <i class="fas fa-users" style="font-size:40px;display:block;margin-bottom:14px;color:var(--text-dim);"></i>
    <p style="color:var(--text-muted);font-weight:500;">No students enrolled in this subject yet.</p>
</div>
@else
@if($selectedQuarter === 'final')
<div class="card" style="padding:0;">
    <div class="table-wrap">
        <table class="gradebook-table" id="gradebook-table">
            <thead>
                <tr>
                    <th class="student-name-cell" style="vertical-align:middle;">Student</th>
                    <th class="category-header" style="vertical-align:middle; text-align:center;">1st Quarter</th>
                    <th class="category-header" style="vertical-align:middle; text-align:center;">2nd Quarter</th>
                    <th class="category-header" style="vertical-align:middle; text-align:center;">3rd Quarter</th>
                    <th class="category-header" style="vertical-align:middle; text-align:center;">4th Quarter</th>
                    <th class="category-header" style="vertical-align:middle; text-align:center; background:rgba(30,58,95,0.08); color:var(--primary);">Final Grade</th>
                    <th class="category-header" style="vertical-align:middle; text-align:center;">Rating</th>
                    <th class="category-header" style="vertical-align:middle; text-align:center;">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($enrollments as $enrollment)
                @php
                    $student = $enrollment->student;
                    $studentSummaries = $summaries->get($student->id) ?? collect();
                    $q1 = $studentSummaries->firstWhere('quarter', 1);
                    $q2 = $studentSummaries->firstWhere('quarter', 2);
                    $q3 = $studentSummaries->firstWhere('quarter', 3);
                    $q4 = $studentSummaries->firstWhere('quarter', 4);
                    $final = $studentSummaries->firstWhere('quarter', null);
                @endphp
                <tr>
                    <td class="student-name-cell">
                        <div>{{ $student->name }}</div>
                        <div class="muted">{{ $student->student_id ?? 'N/A' }}</div>
                    </td>
                    <td class="final-grade-cell">{{ $q1 ? (int) $q1->final_grade : '—' }}</td>
                    <td class="final-grade-cell">{{ $q2 ? (int) $q2->final_grade : '—' }}</td>
                    <td class="final-grade-cell">{{ $q3 ? (int) $q3->final_grade : '—' }}</td>
                    <td class="final-grade-cell">{{ $q4 ? (int) $q4->final_grade : '—' }}</td>
                    <td class="final-grade-cell" style="background:rgba(30,58,95,0.03);">
                        @if($final)
                        <span class="badge {{ $final->is_passing ? 'badge-success' : 'badge-danger' }}" style="font-size:14px; font-weight:800; padding:5px 12px;">
                            {{ (int) $final->final_grade }}
                        </span>
                        @else
                        <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td class="final-grade-cell" style="color:var(--text-muted); font-size:12px;">
                        {{ $final ? $final->grade_equivalent : '—' }}
                    </td>
                    <td class="final-grade-cell">
                        @if($final)
                        <span class="badge {{ $final->is_passing ? 'badge-success' : 'badge-danger' }}" style="font-size:11px; padding:3px 8px;">
                            {{ $final->is_passing ? 'Passed' : 'Failed' }}
                        </span>
                        @else
                        <span class="text-muted">—</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@else
<div class="card" style="padding:0;">
    <div class="table-wrap">
        <table class="gradebook-table" id="gradebook-table">
            <thead>
                <tr>
                    <th class="student-name-cell" rowspan="2" style="vertical-align:middle;">Student</th>
                    @foreach($categories as $cat)
                    <th class="category-header" colspan="{{ $cat->assessments->count() }}">
                        {{ $cat->name }} ({{ $cat->weight }}%)
                    </th>
                    @endforeach
                    <th class="category-header" rowspan="2" style="vertical-align:middle;">Initial Grade</th>
                    <th class="category-header" rowspan="2" style="vertical-align:middle;">Quarterly Grade</th>
                </tr>
                <tr>
                    @foreach($categories as $cat)
                        @foreach($cat->assessments as $a)
                        <th class="assessment-header" style="text-align:center;" title="{{ $a->name }} ({{ $a->total_score }})">
                            {{ Str::limit($a->name, 12) }}<br>
                            <span style="font-size:10px;color:var(--text-dim);">/{{ $a->total_score }}</span>
                        </th>
                        @endforeach
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($enrollments as $enrollment)
                @php
                    $student = $enrollment->student;
                    $summary = $summaries->get($student->id);
                @endphp
                <tr>
                    <td class="student-name-cell">
                        <div>{{ $student->name }}</div>
                        <div class="muted">{{ $student->student_id ?? 'N/A' }}</div>
                    </td>
                    @foreach($categories as $cat)
                        @foreach($cat->assessments as $a)
                        @php $existing = $grades->get("{$student->id}_{$a->id}"); @endphp
                        <td style="text-align:center;padding:8px 4px;">
                            <input type="number"
                                class="grade-input"
                                id="grade-{{ $student->id }}-{{ $a->id }}"
                                data-student="{{ $student->id }}"
                                data-assessment="{{ $a->id }}"
                                data-max="{{ $a->total_score }}"
                                value="{{ $existing ? (float) $existing->score : '' }}"
                                min="0"
                                max="{{ $a->total_score }}"
                                step="0.01"
                                placeholder="—"
                                oninput="onGradeInput(this)">
                        </td>
                        @endforeach
                    @endforeach
                    <td class="final-grade-cell" id="avg-{{ $student->id }}" style="color:var(--text-muted);">
                        {{ $summary ? number_format($summary->weighted_average, 2) : '—' }}
                    </td>
                    <td class="final-grade-cell">
                        @if($summary)
                        <span class="badge {{ $summary->is_passing ? 'badge-success' : 'badge-danger' }}" style="font-size:13px;">
                            {{ (int) $summary->final_grade }}
                        </span>
                        @else
                        <span class="text-muted">—</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

{{-- Floating Save Bar --}}
<div class="save-bar" id="save-bar">
    <span style="color:var(--text-muted);font-size:13px;">
        <i class="fas fa-circle" style="color:var(--warning);font-size:8px;margin-right:6px;"></i>
        <span id="modified-count">0</span> unsaved change(s)
    </span>
    <button class="btn btn-success" onclick="saveGrades()"><i class="fas fa-save"></i> Save Grades</button>
    <button class="btn btn-ghost btn-sm" onclick="cancelChanges()"><i class="fas fa-times"></i></button>
</div>
@endif

@push('scripts')
<script>
const SAVE_URL     = '{{ route("instructor.gradebook.store", $subject) }}';
const CSRF_TOKEN   = document.querySelector('meta[name="csrf-token"]').content;
let modifiedGrades = {};

function onGradeInput(input) {
    const key = `${input.dataset.student}_${input.dataset.assessment}`;
    const val  = parseFloat(input.value);
    const max  = parseFloat(input.dataset.max);

    if (!isNaN(val) && val > max) {
        input.style.borderColor = 'var(--danger)';
        input.classList.remove('modified');
    } else {
        input.classList.add('modified');
        input.style.borderColor = '';
        modifiedGrades[key] = {
            student_id:    parseInt(input.dataset.student),
            assessment_id: parseInt(input.dataset.assessment),
            score:         val,
        };
    }

    updateSaveBar();
}

function updateSaveBar() {
    const count = Object.keys(modifiedGrades).length;
    document.getElementById('modified-count').textContent = count;
    document.getElementById('save-bar').classList.toggle('visible', count > 0);
}

async function saveGrades() {
    const btn = document.querySelector('#save-bar .btn-success');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';

    try {
        const response = await fetch(SAVE_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': CSRF_TOKEN,
                'Accept': 'application/json',
            },
            body: JSON.stringify({ grades: Object.values(modifiedGrades) }),
        });

        if (!response.ok) {
            const err = await response.json();
            alert('Error: ' + (err.message || 'Failed to save grades.'));
            return;
        }

        Object.keys(modifiedGrades).forEach(key => {
            const [studentId, assessmentId] = key.split('_');
            const input = document.getElementById(`grade-${studentId}-${assessmentId}`);
            if (input) {
                input.classList.remove('modified');
                input.classList.add('saved');
                setTimeout(() => input.classList.remove('saved'), 1500);
            }
        });

        modifiedGrades = {};
        updateSaveBar();
    } catch (e) {
        alert('Network error. Please try again.');
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-save"></i> Save Grades';
    }
}

function cancelChanges() {
    Object.keys(modifiedGrades).forEach(key => {
        const [studentId, assessmentId] = key.split('_');
        const input = document.getElementById(`grade-${studentId}-${assessmentId}`);
        if (input) input.classList.remove('modified');
    });
    modifiedGrades = {};
    updateSaveBar();
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Tab' || e.key === 'Enter') {
        const inputs = Array.from(document.querySelectorAll('.grade-input'));
        const curr = document.activeElement;
        const idx  = inputs.indexOf(curr);
        if (idx >= 0) {
            e.preventDefault();
            const next = inputs[e.shiftKey ? idx - 1 : idx + 1];
            if (next) next.focus();
        }
    }
});

document.getElementById('import-file-input').addEventListener('change', function() {
    const submitBtn = document.getElementById('import-submit');
    submitBtn.style.display = this.files.length > 0 ? 'inline-block' : 'none';
});
</script>
@endpush
@endsection
