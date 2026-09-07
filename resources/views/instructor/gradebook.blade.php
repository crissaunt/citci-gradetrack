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

    /* ── Category Picker ─────────────────────────────────────── */
    .cat-picker {
        position: relative;
        min-width: 190px;
        flex: 1;
    }
    .cat-picker-trigger {
        width: 100%;
        background: var(--bg-card);
        border: 1px solid var(--border-strong);
        border-radius: var(--radius-sm);
        padding: 10px 38px 10px 14px;
        font-size: 14px;
        color: var(--text);
        font-family: inherit;
        cursor: pointer;
        text-align: left;
        display: flex;
        align-items: center;
        justify-content: space-between;
        height: 44px;
        transition: border-color 0.2s, box-shadow 0.2s;
        outline: none;
        gap: 8px;
    }
    .cat-picker-trigger:focus, .cat-picker-trigger.open {
        border-color: var(--accent);
        box-shadow: 0 0 0 3px rgba(0,82,255,0.12);
    }
    .cat-picker-dropdown {
        display: none;
        position: absolute;
        top: calc(100% + 6px);
        left: 0;
        right: 0;
        background: var(--bg-card);
        border: 1px solid var(--border-strong);
        border-radius: var(--radius-sm);
        box-shadow: var(--shadow-lg);
        z-index: 400;
        overflow: hidden;
        min-width: 220px;
    }
    .cat-picker-dropdown.open { display: block; animation: dropIn 0.15s ease; }
    @keyframes dropIn { from { opacity:0; transform:translateY(-6px); } to { opacity:1; transform:translateY(0); } }
    .cat-picker-list { max-height: 220px; overflow-y: auto; }
    .cat-picker-item {
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 9px 12px;
        cursor: pointer;
        font-size: 13.5px;
        color: var(--text);
        transition: background 0.12s;
    }
    .cat-picker-item:hover { background: var(--muted); }
    .cat-picker-item.selected { background: rgba(0,82,255,0.07); color: var(--accent); font-weight: 600; }
    .cat-picker-item .cat-name { flex: 1; }
    .cat-action-btn {
        width: 26px; height: 26px;
        border: none; background: transparent;
        border-radius: 5px;
        cursor: pointer;
        display: flex; align-items: center; justify-content: center;
        font-size: 11px;
        transition: background 0.15s, color 0.15s;
        color: var(--text-muted);
        flex-shrink: 0;
    }
    .cat-action-btn:hover.edit  { background: rgba(0,82,255,0.1); color: var(--accent); }
    .cat-action-btn:hover.del   { background: rgba(220,38,38,0.1); color: var(--danger); }
    .cat-divider { height: 1px; background: var(--border); margin: 4px 0; }
    .cat-add-btn {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 14px;
        font-size: 13px;
        font-weight: 600;
        color: var(--accent);
        cursor: pointer;
        transition: background 0.12s;
        background: none;
        border: none;
        width: 100%;
        text-align: left;
        font-family: inherit;
    }
    .cat-add-btn:hover { background: rgba(0,82,255,0.05); }
    .cat-inline-form {
        padding: 10px 12px;
        display: flex;
        flex-direction: column;
        gap: 8px;
        background: var(--muted);
        border-top: 1px solid var(--border);
    }
    .cat-inline-form input {
        width: 100%;
        padding: 7px 10px;
        border: 1px solid var(--border-strong);
        border-radius: 6px;
        font-size: 13px;
        font-family: inherit;
        outline: none;
        background: var(--bg-card);
        color: var(--text);
    }
    .cat-inline-form input:focus { border-color: var(--accent); box-shadow: 0 0 0 2px rgba(0,82,255,0.1); }
    .cat-inline-form .row { display: flex; gap: 6px; align-items: center; }
    .cat-inline-form .row input { flex: 1; }
    .cat-inline-form label { font-size: 11px; font-weight: 600; color: var(--text-secondary); display: block; margin-bottom: 2px; }
    .cat-edit-row {
        display: none;
        padding: 8px 12px;
        gap: 6px;
        background: rgba(0,82,255,0.04);
        border-top: 1px solid var(--border);
        align-items: center;
        flex-wrap: wrap;
    }
    .cat-edit-row.open { display: flex; }
    .cat-edit-row input {
        flex: 1;
        padding: 6px 9px;
        border: 1px solid var(--border-strong);
        border-radius: 6px;
        font-size: 13px;
        font-family: inherit;
        outline: none;
        background: var(--bg-card);
        color: var(--text);
        min-width: 80px;
    }
    .cat-edit-row input:focus { border-color: var(--accent); }
    /* Editable Category Header in Gradebook */
    .gradebook-table .editable-cat-header {
        cursor: pointer;
        user-select: none;
        position: relative;
        transition: background 0.15s ease, color 0.15s ease;
    }
    .gradebook-table .editable-cat-header:hover {
        background: rgba(0, 82, 255, 0.08);
        color: var(--accent);
    }
    .editable-cat-header .cat-header-edit-icon {
        font-size: 10px;
        margin-left: 5px;
        opacity: 0;
        transition: opacity 0.15s ease, transform 0.15s ease;
        color: var(--accent);
        vertical-align: middle;
    }
    .gradebook-table .editable-cat-header:hover .cat-header-edit-icon {
        opacity: 0.85;
        transform: scale(1.1);
    }
    .editable-cat-header .cat-header-content {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
    }

    /* Quick Edit Category Modal */
    .cat-modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.55);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
        z-index: 1050;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 16px;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.2s ease, visibility 0.2s ease;
    }
    .cat-modal-backdrop.active {
        opacity: 1;
        visibility: visible;
    }
    .cat-modal-card {
        background: var(--bg-card);
        border: 1px solid var(--border-strong);
        border-radius: var(--radius-lg, 12px);
        width: 100%;
        max-width: 440px;
        box-shadow: var(--shadow-xl);
        overflow: hidden;
        transform: scale(0.95) translateY(10px);
        transition: transform 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .cat-modal-backdrop.active .cat-modal-card {
        transform: scale(1) translateY(0);
    }
    .cat-modal-header {
        padding: 18px 22px;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: var(--muted);
    }
    .cat-modal-title {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 15px;
        font-weight: 700;
        color: var(--text);
        margin: 0;
    }
    .cat-modal-title i {
        color: var(--accent);
        font-size: 16px;
    }
    .cat-modal-close {
        background: transparent;
        border: none;
        color: var(--text-muted);
        font-size: 16px;
        cursor: pointer;
        padding: 4px 8px;
        border-radius: 6px;
        transition: all 0.15s;
    }
    .cat-modal-close:hover {
        background: rgba(0,0,0,0.06);
        color: var(--text);
    }
    .cat-modal-body {
        padding: 22px;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    .cat-modal-footer {
        padding: 14px 22px;
        border-top: 1px solid var(--border);
        background: var(--muted);
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
    }
    /* Toast */
    #cat-toast {
        position: fixed;
        bottom: 28px;
        left: 50%;
        transform: translateX(-50%) translateY(20px);
        background: var(--foreground);
        color: white;
        padding: 11px 20px;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 500;
        z-index: 9999;
        opacity: 0;
        transition: opacity 0.22s, transform 0.22s;
        pointer-events: none;
        white-space: nowrap;
        box-shadow: var(--shadow-xl);
    }
    #cat-toast.show { opacity: 1; transform: translateX(-50%) translateY(0); }
    #cat-toast.error { background: var(--danger); }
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
            @if($mlServiceOnline)
                <button type="button" class="btn btn-warning btn-sm" title="Flask ML Service is Online" onclick="runForecastWithModal('{{ route('instructor.forecasts.run', $subject) }}', { quarter: '{{ $selectedQuarter !== 'final' ? $selectedQuarter : '' }}' })">
                    <i class="fas fa-bolt"></i> Run Forecast
                </button>
            @else
                <button type="button" class="btn btn-warning btn-sm" disabled style="opacity:0.6;cursor:not-allowed;" title="Flask ML Service is offline on port 8001. Run 'python app.py' in forecasting-service/ to enable.">
                    <i class="fas fa-ban"></i> Run Forecast (Offline)
                </button>
            @endif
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
                {{-- Hidden real input --}}
                <input type="hidden" name="assessment_category_id" id="selected-cat-id" required>
                {{-- Custom picker --}}
                <div class="cat-picker" id="cat-picker">
                    <button type="button" class="cat-picker-trigger" id="cat-trigger" onclick="toggleCatDropdown()">
                        <span id="cat-trigger-label" style="flex:1;color:var(--text-dim);">Select category…</span>
                        <i class="fas fa-chevron-down" style="font-size:11px;color:var(--text-muted);"></i>
                    </button>
                    <div class="cat-picker-dropdown" id="cat-dropdown">
                        <div class="cat-picker-list" id="cat-list">{{-- filled by JS --}}</div>
                        <div class="cat-divider"></div>
                        <button type="button" class="cat-add-btn" id="cat-add-btn" onclick="showNewCatForm()">
                            <i class="fas fa-plus-circle"></i> New Category
                        </button>
                        <div class="cat-inline-form" id="cat-new-form" style="display:none;">
                            <div>
                                <label>Category Name</label>
                                <input type="text" id="new-cat-name" placeholder="e.g. Recitation" maxlength="100">
                            </div>
                            <div>
                                <label>Weight (%)</label>
                                <input type="number" id="new-cat-weight" placeholder="e.g. 20" min="0" max="100" step="0.01">
                            </div>
                            <div class="row">
                                <button type="button" class="btn btn-primary btn-sm" style="flex:1;" onclick="submitNewCategory()"><i class="fas fa-check"></i> Save</button>
                                <button type="button" class="btn btn-ghost btn-sm" onclick="hideNewCatForm()"><i class="fas fa-times"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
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
                    <th class="category-header editable-cat-header" 
                        colspan="{{ $cat->assessments->count() }}"
                        data-cat-id="{{ $cat->id }}"
                        data-cat-name="{{ $cat->name }}"
                        data-cat-weight="{{ $cat->weight }}"
                        title="Double-tap or double-click to edit category">
                        <span class="cat-header-content">
                            <span class="cat-header-title">{{ $cat->name }} ({{ number_format($cat->weight, 2) }}%)</span>
                            <i class="fas fa-pencil-alt cat-header-edit-icon" title="Edit Category"></i>
                        </span>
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

// ── Category Picker ────────────────────────────────────────────────────────
const STORE_CAT_URL  = '{{ route("instructor.subjects.categories.store", $subject) }}';
const UPDATE_CAT_URL = '{{ url("instructor/categories") }}'; // /{id}
const DELETE_CAT_URL = '{{ url("instructor/categories") }}'; // /{id}
const CSRF           = document.querySelector('meta[name="csrf-token"]').content;

// Seed initial categories from server
let cats = @json($categories->map(fn($c) => ['id' => $c->id, 'name' => $c->name, 'weight' => $c->weight]));
let selectedCatId   = null;
let editingCatId    = null;

function renderCatList() {
    const list = document.getElementById('cat-list');
    list.innerHTML = '';
    cats.forEach(cat => {
        const item = document.createElement('div');
        item.className = 'cat-picker-item' + (cat.id === selectedCatId ? ' selected' : '');
        item.dataset.id = cat.id;
        item.innerHTML = `
            <span class="cat-name">${cat.name}</span>
            <span style="font-size:11px;color:var(--text-muted);margin-right:4px;">${cat.weight}%</span>
            <button type="button" class="cat-action-btn edit" title="Edit" onclick="startEditCat(event, ${cat.id})">
                <i class="fas fa-pencil-alt"></i>
            </button>`;
        item.querySelector('.cat-name').addEventListener('click', () => selectCat(cat.id, cat.name));
        list.appendChild(item);

        // Inline edit row per item
        const editRow = document.createElement('div');
        editRow.className = 'cat-edit-row';
        editRow.id = `edit-row-${cat.id}`;
        editRow.innerHTML = `
            <input type="text"   id="edit-name-${cat.id}"   value="${cat.name}"   placeholder="Name"   style="flex:2;">
            <input type="number" id="edit-weight-${cat.id}" value="${cat.weight}" placeholder="Weight" style="flex:1;" min="0" max="100" step="0.01">
            <button type="button" class="btn btn-primary btn-sm" onclick="saveEditCat(${cat.id})"><i class="fas fa-check"></i></button>
            <button type="button" class="btn btn-ghost btn-sm"   onclick="cancelEditCat(${cat.id})"><i class="fas fa-times"></i></button>`;
        list.appendChild(editRow);
    });
}

function selectCat(id, name) {
    selectedCatId = id;
    document.getElementById('selected-cat-id').value = id;
    document.getElementById('cat-trigger-label').textContent = name;
    document.getElementById('cat-trigger-label').style.color = 'var(--text)';
    closeCatDropdown();
}

function toggleCatDropdown() {
    const dd = document.getElementById('cat-dropdown');
    const tr = document.getElementById('cat-trigger');
    const open = dd.classList.contains('open');
    if (open) { closeCatDropdown(); }
    else {
        renderCatList();
        dd.classList.add('open');
        tr.classList.add('open');
    }
}

function closeCatDropdown() {
    document.getElementById('cat-dropdown').classList.remove('open');
    document.getElementById('cat-trigger').classList.remove('open');
    cancelEditCat(editingCatId);
    hideNewCatForm();
}

// Close on outside click
document.addEventListener('click', e => {
    if (!document.getElementById('cat-picker').contains(e.target)) closeCatDropdown();
});

// ── New category ──────────────────────────────────────────────────────────
function showNewCatForm() {
    document.getElementById('cat-new-form').style.display = 'flex';
    document.getElementById('cat-add-btn').style.display  = 'none';
    document.getElementById('new-cat-name').focus();
}
function hideNewCatForm() {
    document.getElementById('cat-new-form').style.display = 'none';
    document.getElementById('cat-add-btn').style.display  = 'flex';
    document.getElementById('new-cat-name').value   = '';
    document.getElementById('new-cat-weight').value = '';
}

async function submitNewCategory() {
    const name   = document.getElementById('new-cat-name').value.trim();
    const weight = document.getElementById('new-cat-weight').value;
    if (!name)   { catToast('Please enter a category name.', true); return; }
    if (weight === '') { catToast('Please enter a weight.', true); return; }

    const res  = await fetch(STORE_CAT_URL, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
        body: JSON.stringify({ name, weight: parseFloat(weight) }),
    });
    const data = await res.json();
    if (data.success) {
        cats.push(data.category);
        selectCat(data.category.id, data.category.name);
        catToast(`"${data.category.name}" added`);
        hideNewCatForm();
        renderCatList();
    } else {
        catToast(data.message || 'Failed to create category.', true);
    }
}

// ── Edit category ─────────────────────────────────────────────────────────
function startEditCat(e, id) {
    e.stopPropagation();
    if (editingCatId && editingCatId !== id) cancelEditCat(editingCatId);
    editingCatId = id;
    document.getElementById(`edit-row-${id}`).classList.add('open');
    document.getElementById(`edit-name-${id}`).focus();
}

function cancelEditCat(id) {
    if (!id) return;
    const row = document.getElementById(`edit-row-${id}`);
    if (row) row.classList.remove('open');
    editingCatId = null;
}

async function saveEditCat(id) {
    const name   = document.getElementById(`edit-name-${id}`).value.trim();
    const weight = document.getElementById(`edit-weight-${id}`).value;
    if (!name) { catToast('Name cannot be empty.', true); return; }

    const res  = await fetch(`${UPDATE_CAT_URL}/${id}`, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
        body: JSON.stringify({ name, weight: parseFloat(weight) }),
    });
    const data = await res.json();
    if (data.success) {
        const cat = cats.find(c => c.id === id);
        if (cat) { cat.name = data.category.name; cat.weight = data.category.weight; }
        if (selectedCatId === id) {
            document.getElementById('cat-trigger-label').textContent = data.category.name;
        }

        // Update table header in DOM if present
        const th = document.querySelector(`.editable-cat-header[data-cat-id="${id}"]`);
        if (th) {
            th.dataset.catName = data.category.name;
            th.dataset.catWeight = data.category.weight;
            const titleEl = th.querySelector('.cat-header-title');
            if (titleEl) {
                titleEl.textContent = `${data.category.name} (${parseFloat(data.category.weight).toFixed(2)}%)`;
            }
        }

        catToast(`Renamed to "${data.category.name}"`);
        cancelEditCat(id);
        renderCatList();
    } else {
        catToast(data.message || 'Failed to update.', true);
    }
}

// ── Quick Edit Category Modal (Double Tap / Double Click on Header) ─────────
function openEditCatModal(id, name, weight) {
    if (!id) return;
    document.getElementById('quick-cat-id').value = id;
    document.getElementById('quick-cat-name').value = name;
    document.getElementById('quick-cat-weight').value = weight;
    const modal = document.getElementById('cat-edit-modal');
    if (modal) modal.classList.add('active');
    setTimeout(() => {
        const input = document.getElementById('quick-cat-name');
        if (input) {
            input.focus();
            input.select();
        }
    }, 100);
}

function closeEditCatModal() {
    const modal = document.getElementById('cat-edit-modal');
    if (modal) modal.classList.remove('active');
}

async function submitQuickEditCategory() {
    const id = document.getElementById('quick-cat-id').value;
    const name = document.getElementById('quick-cat-name').value.trim();
    const weight = document.getElementById('quick-cat-weight').value;
    const btn = document.getElementById('quick-cat-save-btn');

    if (!name) { catToast('Please enter a category name.', true); return; }
    if (weight === '') { catToast('Please enter a weight percentage.', true); return; }

    const originalBtnHtml = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';

    try {
        const res = await fetch(`${UPDATE_CAT_URL}/${id}`, {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
            body: JSON.stringify({ name, weight: parseFloat(weight) }),
        });
        const data = await res.json();
        if (data.success) {
            // Update table header in DOM
            const th = document.querySelector(`.editable-cat-header[data-cat-id="${id}"]`);
            if (th) {
                th.dataset.catName = data.category.name;
                th.dataset.catWeight = data.category.weight;
                const titleEl = th.querySelector('.cat-header-title');
                if (titleEl) {
                    titleEl.textContent = `${data.category.name} (${parseFloat(data.category.weight).toFixed(2)}%)`;
                }
            }

            // Update in-memory categories array
            const cat = cats.find(c => c.id == id);
            if (cat) {
                cat.name = data.category.name;
                cat.weight = data.category.weight;
            }
            if (selectedCatId == id) {
                document.getElementById('cat-trigger-label').textContent = data.category.name;
            }

            renderCatList();
            closeEditCatModal();
            catToast(`Category "${data.category.name}" updated successfully`);
        } else {
            catToast(data.message || 'Failed to update category.', true);
        }
    } catch (e) {
        catToast('Network error. Please try again.', true);
    } finally {
        btn.disabled = false;
        btn.innerHTML = originalBtnHtml;
    }
}

// Double tap & Double click event bindings for Category Headers
let lastCatTapTime = 0;
let lastCatTapHeader = null;

function initEditableCategoryHeaders() {
    document.querySelectorAll('.editable-cat-header').forEach(header => {
        // Desktop Double Click
        header.addEventListener('dblclick', function(e) {
            e.preventDefault();
            e.stopPropagation();
            openEditCatModal(this.dataset.catId, this.dataset.catName, this.dataset.catWeight);
        });

        // Touch Double Tap detection (within 350ms on mobile/tablet touch screens)
        header.addEventListener('touchend', function(e) {
            const currentTime = new Date().getTime();
            const tapLength = currentTime - lastCatTapTime;
            if (lastCatTapHeader === this && tapLength < 350 && tapLength > 0) {
                e.preventDefault();
                e.stopPropagation();
                openEditCatModal(this.dataset.catId, this.dataset.catName, this.dataset.catWeight);
                lastCatTapTime = 0;
                lastCatTapHeader = null;
            } else {
                lastCatTapTime = currentTime;
                lastCatTapHeader = this;
            }
        });

        // Edit icon click
        const editIcon = header.querySelector('.cat-header-edit-icon');
        if (editIcon) {
            editIcon.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                openEditCatModal(header.dataset.catId, header.dataset.catName, header.dataset.catWeight);
            });
        }
    });
}

// Close modal on escape key or backdrop click
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeEditCatModal();
    }
});

document.addEventListener('click', function(e) {
    const modal = document.getElementById('cat-edit-modal');
    if (modal && e.target === modal) {
        closeEditCatModal();
    }
});

// ── Delete category ───────────────────────────────────────────────────────
async function deleteCat(e, id) {
    e.stopPropagation();
    const cat = cats.find(c => c.id === id);
    if (!confirm(`Delete category "${cat?.name}"? This cannot be undone.`)) return;

    const res  = await fetch(`${DELETE_CAT_URL}/${id}`, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
    });
    const data = await res.json();
    if (data.success) {
        cats = cats.filter(c => c.id !== id);
        if (selectedCatId === id) {
            selectedCatId = null;
            document.getElementById('selected-cat-id').value = '';
            document.getElementById('cat-trigger-label').textContent = 'Select category…';
            document.getElementById('cat-trigger-label').style.color = 'var(--text-dim)';
        }
        catToast(`"${cat?.name}" deleted`);
        renderCatList();
    } else {
        catToast(data.message || 'Could not delete category.', true);
    }
}

// ── Toast ─────────────────────────────────────────────────────────────────
let _toastTimer;
function catToast(msg, isError = false) {
    const t = document.getElementById('cat-toast');
    t.textContent = msg;
    t.className   = 'show' + (isError ? ' error' : '');
    clearTimeout(_toastTimer);
    _toastTimer = setTimeout(() => { t.classList.remove('show', 'error'); }, 3000);
}

// Init
renderCatList();
initEditableCategoryHeaders();
</script>
@endpush

{{-- Quick Edit Category Modal (Double-Tap / Double-Click Header) --}}
<div class="cat-modal-backdrop" id="cat-edit-modal" role="dialog" aria-modal="true" aria-labelledby="cat-edit-modal-title">
    <div class="cat-modal-card">
        <div class="cat-modal-header">
            <h3 class="cat-modal-title" id="cat-edit-modal-title">
                <i class="fas fa-edit"></i> Edit Category
            </h3>
            <button type="button" class="cat-modal-close" onclick="closeEditCatModal()" aria-label="Close">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form id="quick-edit-cat-form" data-no-skeleton onsubmit="event.preventDefault(); submitQuickEditCategory();">
            <div class="cat-modal-body">
                <input type="hidden" id="quick-cat-id">
                <div class="form-group" style="margin:0;">
                    <label class="form-label" for="quick-cat-name">Category Name <span style="color:var(--danger);">*</span></label>
                    <input type="text" id="quick-cat-name" class="form-control" required maxlength="100" placeholder="e.g. WRITTEN WORKS">
                </div>
                <div class="form-group" style="margin:0;">
                    <label class="form-label" for="quick-cat-weight">Weight Percentage (%) <span style="color:var(--danger);">*</span></label>
                    <input type="number" id="quick-cat-weight" class="form-control" required min="0" max="100" step="0.01" placeholder="e.g. 30.00">
                    <small class="text-muted" style="font-size:11.5px;margin-top:4px;display:block;">
                        The percentage of the final quarter grade contributed by this category.
                    </small>
                </div>
            </div>
            <div class="cat-modal-footer">
                <button type="button" class="btn btn-outline btn-sm" onclick="closeEditCatModal()">Cancel</button>
                <button type="submit" class="btn btn-primary btn-sm" id="quick-cat-save-btn">
                    <i class="fas fa-check"></i> Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Toast element --}}
<div id="cat-toast"></div>
@endsection
