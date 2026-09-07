@extends('layouts.app')

@section('title', ($department ? $department->code : 'Department') . ' Chair Dashboard')
@section('page-title', ($department ? $department->name : 'Department') . ' — Department Head')
@section('page-subtitle', 'Curriculum, Faculty Loads & Academic Performance Monitoring')

@push('styles')
<style>
    .dash-stat-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .dash-stat-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 20px 22px;
        position: relative;
        overflow: hidden;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .dash-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-lg);
    }
    .dash-stat-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        background: var(--gradient-accent);
    }
    .dash-stat-card.green::before { background: linear-gradient(90deg, #16a34a, #22c55e); }
    .dash-stat-card.red::before   { background: linear-gradient(90deg, #dc2626, #ef4444); }
    .dash-stat-card.amber::before { background: linear-gradient(90deg, #d97706, #f59e0b); }

    .dash-stat-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        margin-bottom: 14px;
    }
    .dash-stat-icon {
        width: 42px; height: 42px;
        border-radius: var(--radius-sm);
        display: flex; align-items: center; justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
    }
    .dash-stat-icon.blue  { background: rgba(0,82,255,0.1);  color: var(--accent); }
    .dash-stat-icon.green { background: rgba(22,163,74,0.1); color: #16a34a; }
    .dash-stat-icon.red   { background: rgba(220,38,38,0.1); color: var(--danger); }
    .dash-stat-icon.amber { background: rgba(217,119,6,0.1); color: #d97706; }

    .dash-stat-value {
        font-family: 'Calistoga', Georgia, serif;
        font-size: 36px;
        font-weight: 400;
        line-height: 1;
        color: var(--text);
        margin-bottom: 4px;
    }
    .dash-stat-label {
        font-size: 13px;
        color: var(--text-muted);
        font-weight: 500;
    }
</style>
@endpush

@section('content')
<div class="content-container">

    {{-- ── Department Banner ── --}}
    <div class="card mb-4" style="background: linear-gradient(135deg, rgba(0,82,255,0.06), rgba(77,124,255,0.02)); border: 1px solid rgba(0,82,255,0.15);">
        <div class="flex items-center justify-between" style="padding: 18px 24px;">
            <div class="flex items-center gap-3">
                <div style="width: 48px; height: 48px; border-radius: 12px; background: var(--gradient-accent); color: white; display: flex; align-items: center; justify-content: center; font-size: 18px; font-weight: 700;">
                    {{ $department ? $department->code : 'DP' }}
                </div>
                <div>
                    <h2 style="font-size: 18px; font-weight: 700; color: var(--text);">{{ $department ? $department->name : 'Department Portal' }}</h2>
                    <p style="font-size: 13px; color: var(--text-muted);">Department Chair: <strong>{{ auth()->user()->name }}</strong> | College: <strong>{{ $department && $department->college ? $department->college->name : 'CITCI' }}</strong></p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('dept-head.subjects.index') }}" class="btn btn-primary" style="font-size: 12.5px; padding: 7px 14px;">
                    <i class="fas fa-plus"></i> Manage Subjects
                </a>
            </div>
        </div>
    </div>

    {{-- ── Stat Cards ── --}}
    <div class="dash-stat-grid">
        <div class="dash-stat-card">
            <div class="dash-stat-top">
                <div class="dash-stat-icon blue"><i class="fas fa-book-open"></i></div>
                <span class="dash-stat-badge">SUBJECTS</span>
            </div>
            <div class="dash-stat-value">{{ $stats['total_subjects'] }}</div>
            <div class="dash-stat-label">Department Courses</div>
        </div>

        <div class="dash-stat-card green">
            <div class="dash-stat-top">
                <div class="dash-stat-icon green"><i class="fas fa-user-graduate"></i></div>
                <span class="dash-stat-badge">STUDENTS</span>
            </div>
            <div class="dash-stat-value">{{ $stats['total_students'] }}</div>
            <div class="dash-stat-label">Enrolled in {{ $department ? $department->code : 'Dept' }}</div>
        </div>

        <div class="dash-stat-card amber">
            <div class="dash-stat-top">
                <div class="dash-stat-icon amber"><i class="fas fa-chalkboard-teacher"></i></div>
                <span class="dash-stat-badge">FACULTY</span>
            </div>
            <div class="dash-stat-value">{{ $stats['total_instructors'] }}</div>
            <div class="dash-stat-label">Department Instructors</div>
        </div>

        <div class="dash-stat-card red">
            <div class="dash-stat-top">
                <div class="dash-stat-icon red"><i class="fas fa-exclamation-triangle"></i></div>
                <span class="dash-stat-badge">AT-RISK</span>
            </div>
            <div class="dash-stat-value">{{ $stats['at_risk_students'] }}</div>
            <div class="dash-stat-label">Struggling Students</div>
        </div>
    </div>

    {{-- ── Department Instructors Load ── --}}
    <div class="card mb-4">
        <div class="card-header flex items-center justify-between">
            <div>
                <h3 style="font-size: 16px; font-weight: 700;">Department Faculty & Teaching Allocations</h3>
                <p style="font-size: 12.5px; color: var(--text-muted); margin-top: 2px;">Instructors assigned to {{ $department ? $department->code : 'this department' }}</p>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Instructor</th>
                        <th>Employee ID</th>
                        <th>Email</th>
                        <th>Assigned Subjects in {{ $department ? $department->code : 'Dept' }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($instructors as $inst)
                    <tr>
                        <td>
                            <div class="flex items-center gap-2">
                                <div class="sidebar-avatar" style="width: 32px; height: 32px; font-size: 12px;">{{ strtoupper(substr($inst->name, 0, 1)) }}</div>
                                <span style="font-weight: 600;">{{ $inst->name }}</span>
                            </div>
                        </td>
                        <td><span style="font-family: 'JetBrains Mono', monospace; font-size: 12px;">{{ $inst->employee_id ?? 'N/A' }}</span></td>
                        <td>{{ $inst->email }}</td>
                        <td>
                            @if($inst->taughtSubjects->isNotEmpty())
                                <div class="flex gap-2" style="flex-wrap: wrap;">
                                    @foreach($inst->taughtSubjects as $subj)
                                        <span class="badge badge-gray" title="{{ $subj->name }} ({{ $subj->units }} units)">{{ $subj->code }}</span>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-muted" style="font-size: 12px; font-style: italic;">No subjects assigned yet</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted" style="padding: 24px;">No instructors currently registered under this department.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ── Department At-Risk Alerts ── --}}
    <div class="card">
        <div class="card-header flex items-center justify-between">
            <div>
                <h3 style="font-size: 16px; font-weight: 700; color: var(--danger);"><i class="fas fa-exclamation-circle"></i> Department Early Warning Alerts</h3>
                <p style="font-size: 12.5px; color: var(--text-muted); margin-top: 2px;">Students in {{ $department ? $department->code : 'department' }} flagged as at-risk by AI</p>
            </div>
            <a href="{{ route('dept-head.forecasts.index') }}" class="btn btn-outline" style="font-size: 12.5px; padding: 6px 12px;">
                <i class="fas fa-brain"></i> All Forecasts
            </a>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Subject</th>
                        <th>Risk Level</th>
                        <th>Probability</th>
                        <th>Recommendation</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentForecasts as $f)
                    <tr>
                        <td>
                            <div style="font-weight: 600;">{{ $f->student?->name }}</div>
                            <div style="font-size: 11px; color: var(--text-muted); font-family: 'JetBrains Mono', monospace;">{{ $f->student?->student_id }}</div>
                        </td>
                        <td>
                            <div style="font-weight: 500;">{{ $f->subject?->code }}</div>
                            <div style="font-size: 11px; color: var(--text-muted);">{{ Str::limit($f->subject?->name, 24) }}</div>
                        </td>
                        <td>
                            @php
                                $rClass = match($f->risk_level) {
                                    'Critical' => 'badge-danger',
                                    'High' => 'badge-warning',
                                    default => 'badge-info',
                                };
                            @endphp
                            <span class="badge {{ $rClass }}">{{ $f->risk_level }}</span>
                        </td>
                        <td><span style="font-family: 'JetBrains Mono', monospace; font-weight: 600;">{{ number_format($f->probability * 100, 1) }}%</span></td>
                        <td>
                            <div style="font-size: 12px; color: var(--text-secondary);">{{ Str::limit($f->recommendation ?? 'Consult instructor', 50) }}</div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted" style="padding: 24px;">No students currently flagged in this department.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
