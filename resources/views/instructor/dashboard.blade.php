@extends('layouts.app')

@section('title', 'Instructor Dashboard')
@section('page-title', 'My Classes')
@section('page-subtitle', '— Instructor Overview')

@section('content')

@if($recentAtRisk->isNotEmpty())
<div class="alert alert-warning">
    <i class="fas fa-exclamation-triangle"></i>
    <strong>{{ $recentAtRisk->count() }} at-risk student(s)</strong> detected across your classes. Review the details below.
</div>
@endif

<div class="page-header">
    <div>
        <div class="breadcrumb">
            <span>Dashboard</span>
        </div>
        <h1>My Subjects</h1>
        <p>Select a subject to open its gradebook and manage grades.</p>
    </div>
</div>

@if($subjectStats->isEmpty())
<div class="card" style="text-align:center;padding:48px;">
    <i class="fas fa-book-open" style="font-size:40px;color:var(--text-dim);display:block;margin-bottom:14px;"></i>
    <p style="color:var(--text-muted);font-weight:500;">You have no assigned subjects this term. Please contact the administrator.</p>
</div>
@else
<div class="stat-grid">
    @foreach($subjectStats as $item)
    @php $subject = $item['subject']; @endphp
    <a href="{{ route('instructor.gradebook.show', $subject) }}" style="text-decoration:none;">
        <div class="card" style="cursor:pointer;padding:0;overflow:hidden;transition:all 0.2s;">
            <div style="padding:18px 20px 14px;">
                <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:10px;">
                    <span class="badge badge-primary" style="font-size:12px;font-weight:700;">{{ $subject->code }}</span>
                    <i class="fas fa-chevron-right" style="color:var(--text-dim);font-size:13px;"></i>
                </div>
                <div style="font-weight:700;font-size:15px;color:var(--text);line-height:1.3;margin-bottom:4px;">{{ $subject->name }}</div>
                <div class="text-sm text-muted">{{ $subject->semester?->name ?? '' }} · {{ $subject->units }} units</div>
            </div>
            <div style="border-top:1px solid var(--border);padding:12px 20px;display:flex;align-items:center;justify-content:space-between;background:var(--bg-card-alt);">
                <div style="display:flex;align-items:center;gap:8px;">
                    <i class="fas fa-users" style="color:var(--text-muted);font-size:13px;"></i>
                    <span class="text-sm font-semibold">{{ $item['enrolled'] }}</span>
                    <span class="text-sm text-muted">Enrolled</span>
                </div>
                @if($item['at_risk'] > 0)
                <div style="display:flex;align-items:center;gap:8px;">
                    <i class="fas fa-exclamation-circle" style="color:var(--danger);font-size:13px;"></i>
                    <span class="text-sm font-semibold" style="color:var(--danger);">{{ $item['at_risk'] }}</span>
                    <span class="text-sm text-muted">At Risk</span>
                </div>
                @else
                <div style="display:flex;align-items:center;gap:6px;">
                    <span class="badge badge-success" style="font-size:10px;font-weight:700;">All on track</span>
                </div>
                @endif
            </div>
            @if($item['at_risk'] > 0)
            <div style="padding:0 20px 14px;background:var(--bg-card-alt);">
                <div class="progress" style="height:6px;">
                    <div class="progress-bar danger" style="width:{{ $item['enrolled'] > 0 ? round($item['at_risk']/$item['enrolled']*100) : 0 }}%"></div>
                </div>
            </div>
            @endif
        </div>
    </a>
    @endforeach
</div>
@endif

@if($recentAtRisk->isNotEmpty())
<div class="card mt-6" style="margin-top:24px;">
    <div class="card-header">
        <div>
            <div class="card-title"><i class="fas fa-exclamation-circle" style="color:var(--danger);margin-right:8px;"></i>At-Risk Students</div>
            <div class="card-subtitle">Latest students flagged across your subjects</div>
        </div>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Student</th><th>Subject</th><th>Risk Level</th><th>Probability</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @foreach($recentAtRisk as $f)
                <tr>
                    <td style="min-width:180px;">
                        <div style="font-weight:600;">{{ $f->student?->name }}</div>
                        <div class="text-sm text-muted">{{ $f->student?->student_id ?? '' }}</div>
                    </td>
                    <td><span class="badge badge-primary">{{ $f->subject?->code }}</span></td>
                    <td><span class="badge risk-{{ strtolower($f->risk_level) }}">{{ $f->risk_level }}</span></td>
                    <td style="min-width:160px;">
                        <div style="display:flex;align-items:center;gap:10px;">
                            <div class="progress" style="width:80px;"><div class="progress-bar danger" style="width:{{ round($f->probability*100) }}%"></div></div>
                            <span class="text-sm" style="font-weight:700;min-width:36px;">{{ round($f->probability*100) }}%</span>
                        </div>
                    </td>
                    <td>
                        <a href="{{ route('instructor.gradebook.show', $f->subject_id) }}" class="btn btn-outline btn-sm">
                            <i class="fas fa-table"></i> Gradebook
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
