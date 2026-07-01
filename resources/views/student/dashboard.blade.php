@extends('layouts.app')

@section('title', 'My Grades')
@section('page-title', 'My Academic Performance')

@section('content')

@if($forecasts->where('is_at_risk', true)->count() > 0)
<div class="alert alert-warning">
    <i class="fas fa-exclamation-triangle"></i>
    <div>
        <strong>⚠️ Academic Risk Alert:</strong>
        You are flagged as at-risk in <strong>{{ $forecasts->where('is_at_risk', true)->count() }} subject(s)</strong>.
        Please consult with your instructors immediately.
        <a href="{{ route('student.forecast') }}" style="color:inherit;text-decoration:underline;margin-left:8px;">View Details →</a>
    </div>
</div>
@endif

{{-- GWA Overview --}}
<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-icon {{ $gwa && $gwa <= 3.0 ? 'green' : 'orange' }}">
            <i class="fas fa-graduation-cap"></i>
        </div>
        <div>
            <div class="stat-value">{{ $gwa ? number_format($gwa, 2) : '—' }}</div>
            <div class="stat-label">Current GWA (1.00 scale)</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-book-open"></i></div>
        <div>
            <div class="stat-value">{{ $subjects->count() }}</div>
            <div class="stat-label">Enrolled Subjects</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
        <div>
            <div class="stat-value">{{ $gradeSummaries->where('is_passing', true)->count() }}</div>
            <div class="stat-label">Subjects Passing</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red"><i class="fas fa-exclamation-triangle"></i></div>
        <div>
            <div class="stat-value">{{ $forecasts->where('is_at_risk', true)->count() }}</div>
            <div class="stat-label">At-Risk Subjects</div>
        </div>
    </div>
</div>

{{-- Subject Cards --}}
<div class="page-header">
    <div class="page-header-left">
        <h1>My Subjects</h1>
    </div>
</div>

@if($subjects->isEmpty())
<div class="card" style="text-align:center;padding:40px;">
    <i class="fas fa-book-open" style="font-size:36px;display:block;margin-bottom:14px;color:var(--text-dim);"></i>
    <p style="color:var(--text-muted);">You are not enrolled in any subjects this term.</p>
</div>
@else
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:16px;">
    @foreach($subjects as $subject)
    @php
        $summary  = $gradeSummaries->get($subject->id);
        $forecast = $forecasts->get($subject->id);
    @endphp
    <a href="{{ route('student.grades.subject', $subject) }}" style="text-decoration:none;">
        <div class="card" style="cursor:pointer;transition:border-color 0.2s;{{ ($forecast && $forecast->is_at_risk) ? 'border-color:rgba(239,68,68,0.5);' : '' }}">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:12px;">
                <div>
                    <span class="badge badge-primary" style="font-size:12px;margin-bottom:6px;">{{ $subject->code }}</span>
                    <div style="font-weight:700;font-size:14px;color:var(--text);">{{ $subject->name }}</div>
                    <div class="text-sm text-muted">{{ $subject->instructor?->name }}</div>
                </div>
                @if($forecast && $forecast->is_at_risk)
                <span class="badge risk-{{ strtolower($forecast->risk_level) }}" style="font-size:11px;">{{ $forecast->risk_level }}</span>
                @endif
            </div>

            <div style="display:flex;gap:20px;margin-bottom:12px;">
                <div>
                    <div style="font-size:20px;font-weight:800;color:var(--text);">
                        {{ $summary ? number_format($summary->weighted_average, 1) : '—' }}
                    </div>
                    <div class="text-sm text-muted">Initial Average</div>
                </div>
                <div>
                    <div style="font-size:26px;font-weight:800;color:{{ $summary && $summary->is_passing ? 'var(--success)' : 'var(--danger)' }};">
                        {{ $summary ? (int) $summary->final_grade : '—' }}
                    </div>
                    <div class="text-sm text-muted">Final Grade</div>
                </div>
                @if($summary)
                <div style="display:flex;flex-direction:column;justify-content:center;">
                    <span class="badge {{ $summary->is_passing ? 'badge-success' : 'badge-danger' }}" style="margin-top:4px;font-size:10px;">
                        {{ $summary->is_passing ? 'Passed' : 'Failed' }}
                    </span>
                    <span style="font-size:10px;color:var(--text-dim);margin-top:4px;">{{ $summary->grade_equivalent }}</span>
                </div>
                @endif
            </div>

            @if($summary)
            <div class="progress">
                <div class="progress-bar {{ $summary->is_passing ? 'success' : 'danger' }}"
                     style="width:{{ min(100, $summary->weighted_average) }}%"></div>
            </div>
            @endif
        </div>
    </a>
    @endforeach
</div>
@endif
@endsection
