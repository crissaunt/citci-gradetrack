@extends('layouts.app')

@section('title', ($college ? $college->code : 'College') . ' Dean Dashboard')
@section('page-title', ($college ? $college->name : 'College') . ' — Dean Dashboard')
@section('page-subtitle', 'Academic Leadership & College Oversight')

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
    .dash-stat-card.purple::before { background: linear-gradient(90deg, #9333ea, #a855f7); }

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
    .dash-stat-icon.blue   { background: rgba(0,82,255,0.1);  color: var(--accent); }
    .dash-stat-icon.green  { background: rgba(22,163,74,0.1); color: #16a34a; }
    .dash-stat-icon.red    { background: rgba(220,38,38,0.1); color: var(--danger); }
    .dash-stat-icon.purple { background: rgba(147,51,234,0.1); color: #9333ea; }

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

    {{-- ── College Banner ── --}}
    <div class="card mb-4" style="background: linear-gradient(135deg, rgba(0,82,255,0.06), rgba(77,124,255,0.02)); border: 1px solid rgba(0,82,255,0.15);">
        <div class="flex items-center justify-between" style="padding: 18px 24px;">
            <div class="flex items-center gap-3">
                <div style="width: 48px; height: 48px; border-radius: 12px; background: var(--gradient-accent); color: white; display: flex; align-items: center; justify-content: center; font-size: 20px; font-weight: 700;">
                    {{ $college ? substr($college->code, 0, 2) : 'CL' }}
                </div>
                <div>
                    <h2 style="font-size: 18px; font-weight: 700; color: var(--text);">{{ $college ? $college->name : 'College Portal' }}</h2>
                    <p style="font-size: 13px; color: var(--text-muted);">Dean: <strong>{{ auth()->user()->name }}</strong> | Academic Period: <strong>{{ $activePeriod ? $activePeriod->name : 'Active Semester' }}</strong></p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <span class="badge {{ $mlServiceOnline ? 'badge-success' : 'badge-danger' }}">
                    <i class="fas fa-circle" style="font-size: 8px;"></i> ML Engine {{ $mlServiceOnline ? 'Online' : 'Offline' }}
                </span>
                <a href="{{ route('dean.forecasts.index') }}" class="btn btn-primary" style="font-size: 12.5px; padding: 7px 14px;">
                    <i class="fas fa-brain"></i> College Forecasts
                </a>
            </div>
        </div>
    </div>

    {{-- ── Stat Cards ── --}}
    <div class="dash-stat-grid">
        <div class="dash-stat-card">
            <div class="dash-stat-top">
                <div class="dash-stat-icon blue"><i class="fas fa-sitemap"></i></div>
                <span class="dash-stat-badge">DEPARTMENTS</span>
            </div>
            <div class="dash-stat-value">{{ $stats['total_departments'] }}</div>
            <div class="dash-stat-label">Academic Departments</div>
        </div>

        <div class="dash-stat-card green">
            <div class="dash-stat-top">
                <div class="dash-stat-icon green"><i class="fas fa-user-graduate"></i></div>
                <span class="dash-stat-badge">STUDENTS</span>
            </div>
            <div class="dash-stat-value">{{ $stats['total_students'] }}</div>
            <div class="dash-stat-label">Enrolled in College</div>
        </div>

        <div class="dash-stat-card purple">
            <div class="dash-stat-top">
                <div class="dash-stat-icon purple"><i class="fas fa-chalkboard-teacher"></i></div>
                <span class="dash-stat-badge">FACULTY</span>
            </div>
            <div class="dash-stat-value">{{ $stats['total_instructors'] }}</div>
            <div class="dash-stat-label">Teaching Instructors</div>
        </div>

        <div class="dash-stat-card red">
            <div class="dash-stat-top">
                <div class="dash-stat-icon red"><i class="fas fa-exclamation-triangle"></i></div>
                <span class="dash-stat-badge">AT-RISK</span>
            </div>
            <div class="dash-stat-value">{{ $stats['at_risk_students'] }}</div>
            <div class="dash-stat-label">Students Flagged by AI</div>
        </div>
    </div>

    {{-- ── Departments Table ── --}}
    <div class="card mb-4">
        <div class="card-header flex items-center justify-between">
            <div>
                <h3 style="font-size: 16px; font-weight: 700;">Departments & Programs in {{ $college ? $college->code : 'College' }}</h3>
                <p style="font-size: 12.5px; color: var(--text-muted); margin-top: 2px;">Overview of academic programs under this college unit</p>
            </div>
            <a href="{{ route('dean.subjects') }}" class="btn btn-outline" style="font-size: 12.5px; padding: 6px 12px;">
                <i class="fas fa-book"></i> View All Subjects
            </a>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Program Name</th>
                        <th>Department Chair</th>
                        <th>Students</th>
                        <th>Faculty</th>
                        <th>Subjects</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($departments as $dept)
                    <tr>
                        <td><strong><span class="badge badge-primary">{{ $dept->code }}</span></strong></td>
                        <td>
                            <div style="font-weight: 600;">{{ $dept->name }}</div>
                            <div style="font-size: 12px; color: var(--text-muted);">{{ Str::limit($dept->description, 60) }}</div>
                        </td>
                        <td>
                            @php $chair = $dept->departmentHead; @endphp
                            @if($chair)
                                <span style="font-weight: 500;">{{ $chair->name }}</span>
                            @else
                                <span class="text-muted" style="font-style: italic;">Unassigned</span>
                            @endif
                        </td>
                        <td><strong>{{ $dept->student_count }}</strong></td>
                        <td><strong>{{ $dept->instructor_count }}</strong></td>
                        <td><strong>{{ $dept->subject_count }}</strong></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted" style="padding: 24px;">No departments found for this college.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ── At-Risk Early Warning Table ── --}}
    <div class="card">
        <div class="card-header flex items-center justify-between">
            <div>
                <h3 style="font-size: 16px; font-weight: 700; color: var(--danger);"><i class="fas fa-shield-alt"></i> College-Wide At-Risk Students</h3>
                <p style="font-size: 12.5px; color: var(--text-muted); margin-top: 2px;">Proactive early-warning machine learning alerts across all college departments</p>
            </div>
            <a href="{{ route('dean.forecasts.index') }}" class="btn btn-outline" style="font-size: 12.5px; padding: 6px 12px;">
                <i class="fas fa-list"></i> Full Risk Roster
            </a>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Department</th>
                        <th>Subject</th>
                        <th>Risk Level</th>
                        <th>Probability</th>
                        <th>Primary Risk Driver</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentForecasts as $f)
                    <tr>
                        <td>
                            <div style="font-weight: 600;">{{ $f->student?->name }}</div>
                            <div style="font-size: 11px; color: var(--text-muted); font-family: 'JetBrains Mono', monospace;">{{ $f->student?->student_id }}</div>
                        </td>
                        <td><span class="badge badge-gray">{{ $f->student?->department?->code ?? 'N/A' }}</span></td>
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
                        <td>
                            <div style="font-family: 'JetBrains Mono', monospace; font-weight: 600;">{{ number_format($f->probability * 100, 1) }}%</div>
                        </td>
                        <td>
                            <div style="font-size: 12px; color: var(--text-secondary);">
                                {{ Str::limit($f->recommendation ?? 'Review academic status', 50) }}
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted" style="padding: 24px;">No at-risk students currently flagged by the AI model in this college.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
