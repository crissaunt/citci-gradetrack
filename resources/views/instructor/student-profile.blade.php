@extends('layouts.app')

@section('title', $student->name . ' — Profile')
@section('page-title', 'Student Profile')
@section('page-subtitle', '— ' . $student->name)

@push('styles')
<style>
    .profile-header {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 24px;
    }
    .profile-avatar {
        width: 64px;
        height: 64px;
        border-radius: var(--radius-sm);
        background: var(--gradient-accent);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        font-weight: 800;
        color: #ffffff;
        flex-shrink: 0;
        box-shadow: var(--shadow-accent);
    }
    .profile-info h1 { font-size: 22px; font-weight: 800; color: var(--text); margin-bottom: 4px; }
    .profile-info .muted { color: var(--text-muted); font-size: 13px; font-weight: 500; }
    .profile-status { margin-left: auto; }
    .chart-container {
        position: relative;
        height: 280px;
        width: 100%;
    }
</style>
@endpush

@section('content')
<div class="breadcrumb">
    <a href="{{ route('instructor.dashboard') }}">Dashboard</a>
    <i class="fas fa-chevron-right" style="font-size:9px;"></i>
    <span>Student Profile</span>
</div>

<div class="profile-header">
    <div class="profile-avatar">{{ strtoupper(substr($student->name, 0, 1)) }}</div>
    <div class="profile-info">
        <h1>{{ $student->name }}</h1>
        <div class="muted">{{ $student->student_id ?? 'N/A' }} · {{ $student->email }}</div>
    </div>
    <div class="profile-status">
        @if($atRiskCount > 0)
        <span class="badge badge-danger" style="font-size:13px;padding:6px 14px;">
            <i class="fas fa-exclamation-triangle" style="font-size:11px;"></i> {{ $atRiskCount }} At-Risk
        </span>
        @else
        <span class="badge badge-success" style="font-size:13px;padding:6px 14px;">
            <i class="fas fa-check-circle" style="font-size:11px;"></i> On Track
        </span>
        @endif
    </div>
</div>

<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-graduation-cap"></i></div>
        <div>
            <div class="stat-value">{{ $gwa ? number_format($gwa, 2) : '—' }}</div>
            <div class="stat-label">Current GWA</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon cyan"><i class="fas fa-book-open"></i></div>
        <div>
            <div class="stat-value">{{ $subjects->count() }}</div>
            <div class="stat-label">Enrolled Subjects</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
        <div>
            <div class="stat-value">{{ $latestForecasts->where('is_at_risk', false)->count() }}</div>
            <div class="stat-label">On Track</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red"><i class="fas fa-exclamation-triangle"></i></div>
        <div>
            <div class="stat-value">{{ $atRiskCount }}</div>
            <div class="stat-label">At Risk</div>
        </div>
    </div>
</div>

<div class="grid-2" style="margin-bottom:24px;">
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title"><i class="fas fa-chart-line" style="color:var(--primary);margin-right:8px;"></i>Forecast Trend</div>
                <div class="card-subtitle">At-risk probability over time across subjects</div>
            </div>
        </div>
        <div class="chart-container">
            <canvas id="forecastTrendChart"></canvas>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title"><i class="fas fa-chart-bar" style="color:var(--primary);margin-right:8px;"></i>Grade Summary</div>
                <div class="card-subtitle">Final grades per subject</div>
            </div>
        </div>
        <div class="chart-container">
            <canvas id="gradeSummaryChart"></canvas>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div>
            <div class="card-title"><i class="fas fa-list" style="color:var(--primary);margin-right:8px;"></i>Grade History</div>
            <div class="card-subtitle">Quarterly grades and final standing per subject</div>
        </div>
        <a href="{{ url()->previous() }}" class="btn btn-outline btn-sm">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Subject</th>
                    <th>Q1</th>
                    <th>Q2</th>
                    <th>Q3</th>
                    <th>Q4</th>
                    <th>Final</th>
                    <th>Rating</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($subjects as $subject)
                @php
                    $summaries = $gradeSummaries->get($subject->id) ?? collect();
                    $q1 = $summaries->get('1');
                    $q2 = $summaries->get('2');
                    $q3 = $summaries->get('3');
                    $q4 = $summaries->get('4');
                    $final = $summaries->get('final');
                    $forecast = $latestForecasts->get($subject->id);
                @endphp
                <tr style="{{ $forecast && $forecast->is_at_risk ? 'border-left:3px solid var(--danger);' : '' }}">
                    <td style="min-width:180px;">
                        <div style="font-weight:600;color:var(--text);">{{ $subject->code }}</div>
                        <div class="text-sm text-muted">{{ $subject->name }}</div>
                        @if($forecast && $forecast->is_at_risk)
                        <span class="badge risk-{{ strtolower($forecast->risk_level) }}" style="font-size:10px;margin-top:4px;">{{ $forecast->risk_level }}</span>
                        @endif
                    </td>
                    <td class="text-center">{{ $q1 ? (int) $q1->final_grade : '—' }}</td>
                    <td class="text-center">{{ $q2 ? (int) $q2->final_grade : '—' }}</td>
                    <td class="text-center">{{ $q3 ? (int) $q3->final_grade : '—' }}</td>
                    <td class="text-center">{{ $q4 ? (int) $q4->final_grade : '—' }}</td>
                    <td class="text-center" style="font-weight:700;">
                        @if($final)
                        <span class="badge {{ $final->is_passing ? 'badge-success' : 'badge-danger' }}">{{ (int) $final->final_grade }}</span>
                        @else — @endif
                    </td>
                    <td class="text-sm text-muted">{{ $final ? $final->grade_equivalent : '—' }}</td>
                    <td class="text-center">
                        @if($final)
                        <span class="badge {{ $final->is_passing ? 'badge-success' : 'badge-danger' }}">{{ $final->is_passing ? 'Passed' : 'Failed' }}</span>
                        @else — @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" style="text-align:center;padding:40px;color:var(--text-muted);">No grade records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const subjects = @json($subjects->pluck('code'));
    const summaries = @json($gradeSummaries);

    const quarters = ['Q1', 'Q2', 'Q3', 'Q4', 'Final'];

    const trendLabels = quarters;
    const trendDatasets = [];

    @foreach($subjects as $subject)
    @php
        $fHistory = $forecasts->get($subject->id) ?? collect();
        $probByQ = [];
        foreach ([1,2,3,4,null] as $q) {
            $match = $fHistory->firstWhere('quarter', $q);
            $probByQ[] = $match ? round($match->probability * 100) : null;
        }
    @endphp
    trendDatasets.push({
        label: @json($subject->code),
        data: [{{ implode(',', $probByQ) }}],
        borderColor: '{{ "#".substr(md5($subject->id), 0, 6) }}',
        backgroundColor: 'transparent',
        tension: 0.3,
        pointRadius: 4,
        pointHoverRadius: 6,
        borderWidth: 2,
    });
    @endforeach

    const trendCtx = document.getElementById('forecastTrendChart');
    if (trendCtx) {
        new Chart(trendCtx, {
            type: 'line',
            data: { labels: trendLabels, datasets: trendDatasets },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { usePointStyle: true, padding: 20, font: { family: 'Inter', size: 12 } } },
                    tooltip: { mode: 'index', intersect: false }
                },
                scales: {
                    y: { beginAtZero: true, max: 100, grid: { color: '#f3f4f6' }, ticks: { callback: v => v + '%', font: { family: 'Inter', size: 12 } } },
                    x: { grid: { display: false }, ticks: { font: { family: 'Inter', size: 12 } } }
                }
            }
        });
    }

    const gradeLabels = [];
    const gradeData = [];
    const gradeColors = [];

    @foreach($subjects as $subject)
    @php $fin = $gradeSummaries->get($subject->id)?->get('final'); @endphp
    gradeLabels.push(@json($subject->code));
    gradeData.push({{ $fin ? (int) $fin->final_grade : 'null' }});
    gradeColors.push(@json($fin ? ($fin->is_passing ? '#16a34a' : '#dc2626') : '#9ca3af'));
    @endforeach

    const gradeCtx = document.getElementById('gradeSummaryChart');
    if (gradeCtx) {
        new Chart(gradeCtx, {
            type: 'bar',
            data: {
                labels: gradeLabels,
                datasets: [{
                    label: 'Final Grade',
                    data: gradeData,
                    backgroundColor: gradeColors,
                    borderRadius: 6,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, max: 100, grid: { color: '#f3f4f6' }, ticks: { font: { family: 'Inter', size: 12 } } },
                    x: { grid: { display: false }, ticks: { font: { family: 'Inter', size: 12 } } }
                }
            }
        });
    }
});
</script>
@endpush
