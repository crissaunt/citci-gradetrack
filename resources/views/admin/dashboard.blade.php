@extends('layouts.app')

@section('title', 'Admin Dashboard')
@section('page-title', 'Admin Dashboard')
@section('page-subtitle', '— System Overview')

@push('styles')
<style>
    /* ── Dashboard Stat Cards ─────────────────────────────────── */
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
    .dash-stat-card.cyan::before  { background: linear-gradient(90deg, #0891b2, #22d3ee); }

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
    .dash-stat-icon.cyan  { background: rgba(8,145,178,0.1); color: #0891b2; }

    .dash-stat-badge {
        font-family: 'JetBrains Mono', monospace;
        font-size: 10px;
        font-weight: 500;
        letter-spacing: 0.06em;
        padding: 3px 8px;
        border-radius: 20px;
        background: var(--muted);
        color: var(--text-muted);
        white-space: nowrap;
    }
    .dash-stat-value {
        font-family: 'Calistoga', Georgia, serif;
        font-size: 36px;
        font-weight: 400;
        line-height: 1;
        color: var(--text);
        letter-spacing: -0.02em;
        margin-bottom: 4px;
    }
    .dash-stat-label {
        font-size: 13px;
        color: var(--text-muted);
        font-weight: 500;
    }

    /* ── Chart Grid ───────────────────────────────────────────── */
    .chart-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-bottom: 24px;
    }
    @media (max-width: 900px) { .chart-grid { grid-template-columns: 1fr; } }

    .chart-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 20px 22px;
    }
    .chart-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 20px;
    }
    .chart-card-title {
        font-size: 14px;
        font-weight: 700;
        color: var(--text);
        letter-spacing: -0.01em;
    }
    .chart-card-sub {
        font-size: 12px;
        color: var(--text-muted);
        margin-top: 2px;
    }
    .chart-canvas-wrap { position: relative; height: 220px; width: 100%; }

    /* Grade dist legend */
    .dist-bars { display: flex; flex-direction: column; gap: 14px; }
    .dist-row label { font-size: 13px; color: var(--text); font-weight: 500; }
    .dist-row .dist-meta { font-size: 12px; color: var(--text-muted); }
    .dist-row .dist-bar-wrap { margin-top: 5px; }

    /* ── Activity / At-Risk Table ─────────────────────────────── */
    .panel-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 16px;
        margin-bottom: 24px;
    }
    @media (max-width: 1000px) { .panel-grid { grid-template-columns: 1fr; } }

    .risk-avatar {
        width: 32px; height: 32px;
        border-radius: 50%;
        background: var(--gradient-accent);
        display: flex; align-items: center; justify-content: center;
        font-size: 12px; font-weight: 700; color: #fff;
        flex-shrink: 0;
    }

    /* ── Quick Actions ────────────────────────────────────────── */
    .quick-actions-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 12px;
    }
    .quick-action-card {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
        padding: 18px 20px;
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        text-decoration: none;
        color: var(--text);
        transition: border-color 0.2s, box-shadow 0.2s, transform 0.2s;
    }
    .quick-action-card:hover {
        border-color: var(--accent);
        box-shadow: 0 0 0 3px rgba(0,82,255,0.08);
        transform: translateY(-1px);
    }
    .quick-action-icon {
        width: 38px; height: 38px;
        border-radius: var(--radius-sm);
        display: flex; align-items: center; justify-content: center;
        font-size: 15px;
    }
    .quick-action-icon.blue  { background: rgba(0,82,255,0.1);  color: var(--accent); }
    .quick-action-icon.green { background: rgba(22,163,74,0.1); color: #16a34a; }
    .quick-action-icon.amber { background: rgba(245,158,11,0.1); color: #d97706; }
    .quick-action-icon.cyan  { background: rgba(8,145,178,0.1); color: #0891b2; }
    .quick-action-label { font-size: 13px; font-weight: 700; color: var(--text); }
    .quick-action-desc  { font-size: 11.5px; color: var(--text-muted); }

    /* Section labels */
    .section-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 14px;
    }
    .section-title {
        font-size: 13px;
        font-weight: 700;
        color: var(--text);
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .section-title-dot {
        width: 6px; height: 6px;
        border-radius: 50%;
        background: var(--gradient-accent);
        flex-shrink: 0;
    }
</style>
@endpush

@section('content')

{{-- ── Breadcrumb ──────────────────────────────────────────── --}}
<div class="breadcrumb" style="margin-bottom:20px;">
    <span>Dashboard</span>
</div>

{{-- ── Stat Cards ──────────────────────────────────────────── --}}
<div class="dash-stat-grid">
    <div class="dash-stat-card">
        <div class="dash-stat-top">
            <div class="dash-stat-icon blue"><i class="fas fa-user-graduate"></i></div>
            <span class="dash-stat-badge">Students</span>
        </div>
        <div class="dash-stat-value">{{ number_format($stats['total_students']) }}</div>
        <div class="dash-stat-label">Active Students</div>
    </div>
    <div class="dash-stat-card cyan">
        <div class="dash-stat-top">
            <div class="dash-stat-icon cyan"><i class="fas fa-chalkboard-teacher"></i></div>
            <span class="dash-stat-badge">Faculty</span>
        </div>
        <div class="dash-stat-value">{{ number_format($stats['total_instructors']) }}</div>
        <div class="dash-stat-label">Instructors</div>
    </div>
    <div class="dash-stat-card green">
        <div class="dash-stat-top">
            <div class="dash-stat-icon green"><i class="fas fa-book-open"></i></div>
            <span class="dash-stat-badge">This Semester</span>
        </div>
        <div class="dash-stat-value">{{ number_format($stats['total_subjects']) }}</div>
        <div class="dash-stat-label">Active Subjects</div>
    </div>
    <div class="dash-stat-card red">
        <div class="dash-stat-top">
            <div class="dash-stat-icon red"><i class="fas fa-exclamation-triangle"></i></div>
            <span class="dash-stat-badge" style="background:rgba(220,38,38,0.08);color:var(--danger);">Alert</span>
        </div>
        <div class="dash-stat-value" style="color:var(--danger);">{{ number_format($stats['at_risk_students']) }}</div>
        <div class="dash-stat-label">At-Risk Students</div>
    </div>
</div>

{{-- ── Charts Row ──────────────────────────────────────────── --}}
<div class="chart-grid">
    {{-- Enrollment Trend (mocked month data) --}}
    <div class="chart-card">
        <div class="chart-card-header">
            <div>
                <div class="chart-card-title">Enrollment Trend</div>
                <div class="chart-card-sub">Student enrollment over the past 6 months</div>
            </div>
            <span style="font-family:'JetBrains Mono',monospace;font-size:11px;color:var(--text-muted);">Last 6 months</span>
        </div>
        <div class="chart-canvas-wrap">
            <canvas id="enrollmentChart"></canvas>
        </div>
    </div>

    {{-- Grade Distribution --}}
    <div class="chart-card">
        <div class="chart-card-header">
            <div>
                <div class="chart-card-title">Grade Distribution</div>
                <div class="chart-card-sub">Current semester performance overview</div>
            </div>
        </div>
        @if(empty($gradeDistribution) || array_sum(array_column($gradeDistribution, 'value')) === 0)
            <div style="text-align:center;padding:48px 20px;color:var(--text-muted);">
                <i class="fas fa-chart-bar" style="font-size:32px;margin-bottom:12px;display:block;color:var(--text-dim);"></i>
                <div style="font-size:13px;">No grade data yet. Compute summaries in the gradebook first.</div>
            </div>
        @else
            @php $total = max(1, array_sum(array_column($gradeDistribution, 'value'))); @endphp
            <div class="dist-bars">
                @foreach($gradeDistribution as $item)
                <div class="dist-row">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:5px;">
                        <label>{{ $item['label'] }}</label>
                        <span class="dist-meta">{{ $item['value'] }} <span style="font-size:11px;">({{ round($item['value']/$total*100) }}%)</span></span>
                    </div>
                    <div class="dist-bar-wrap">
                        <div class="progress">
                            <div class="progress-bar" style="width:{{ round($item['value']/$total*100) }}%;background:{{ $item['color'] }};"></div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

{{-- ── At-Risk Students + Activity ─────────────────────────── --}}
<div class="panel-grid">
    {{-- At-Risk Table --}}
    <div class="chart-card">
        <div class="section-head">
            <div class="section-title">
                <div class="section-title-dot" style="background:var(--danger);"></div>
                At-Risk Students
            </div>
            <a href="{{ route('admin.forecasts.index') }}" class="btn btn-outline btn-sm">View All</a>
        </div>

        @if($recentForecasts->isEmpty())
            <div style="text-align:center;padding:36px 20px;color:var(--text-muted);">
                <i class="fas fa-shield-alt" style="font-size:32px;margin-bottom:12px;display:block;color:var(--success);"></i>
                <div style="font-size:13px;font-weight:500;">No at-risk students — great work!</div>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Subject</th>
                            <th>Risk Level</th>
                            <th>Probability</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentForecasts as $f)
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:10px;">
                                    <div class="risk-avatar">{{ strtoupper(substr($f->student->name, 0, 1)) }}</div>
                                    <div>
                                        <div style="font-weight:600;font-size:13px;">{{ $f->student->name }}</div>
                                        <div class="text-sm text-muted">{{ $f->student->student_id ?? 'N/A' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge badge-primary">{{ $f->subject->code }}</span></td>
                            <td><span class="badge risk-{{ strtolower($f->risk_level) }}">{{ $f->risk_level }}</span></td>
                            <td>
                                <div style="display:flex;align-items:center;gap:8px;">
                                    <div class="progress" style="width:72px;">
                                        <div class="progress-bar {{ $f->probability >= 0.85 ? 'danger' : ($f->probability >= 0.70 ? 'warning' : 'primary') }}"
                                             style="width:{{ round($f->probability * 100) }}%"></div>
                                    </div>
                                    <span class="text-sm" style="font-weight:600;min-width:32px;">{{ round($f->probability * 100) }}%</span>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- Quick Actions --}}
    <div class="chart-card">
        <div class="section-head">
            <div class="section-title">
                <div class="section-title-dot"></div>
                Quick Actions
            </div>
        </div>
        <div style="display:flex;flex-direction:column;gap:10px;">
            <a href="{{ route('admin.users.create') }}" class="quick-action-card">
                <div class="quick-action-icon blue"><i class="fas fa-user-plus"></i></div>
                <div>
                    <div class="quick-action-label">Add User</div>
                    <div class="quick-action-desc">Create admin, instructor, or student account</div>
                </div>
            </a>
            <a href="{{ route('admin.subjects.create') }}" class="quick-action-card">
                <div class="quick-action-icon green"><i class="fas fa-plus-circle"></i></div>
                <div>
                    <div class="quick-action-label">Add Subject</div>
                    <div class="quick-action-desc">Register a new subject for this term</div>
                </div>
            </a>
            <a href="{{ route('admin.forecasts.index') }}" class="quick-action-card">
                <div class="quick-action-icon cyan"><i class="fas fa-chart-line"></i></div>
                <div>
                    <div class="quick-action-label">View Forecasts</div>
                    <div class="quick-action-desc">Review all academic risk predictions</div>
                </div>
            </a>
            @if($mlServiceOnline)
            <button type="button"
                    onclick="runForecastWithModal('{{ route('admin.forecasts.run-batch') }}', {})"
                    class="quick-action-card"
                    style="width:100%;border:1px solid var(--border);cursor:pointer;text-align:left;background:var(--bg-card);font-family:inherit;">
                <div class="quick-action-icon amber"><i class="fas fa-brain"></i></div>
                <div>
                    <div class="quick-action-label">Run Batch Forecast</div>
                    <div class="quick-action-desc">Update all student risk predictions</div>
                </div>
            </button>
            @else
            <div class="quick-action-card" style="opacity:0.6;cursor:not-allowed;" title="Flask Machine Learning service is offline (port 8001).">
                <div class="quick-action-icon" style="background:rgba(220,38,38,0.1);color:var(--danger);"><i class="fas fa-ban"></i></div>
                <div>
                    <div class="quick-action-label" style="color:var(--text-muted);">Batch Forecast (Offline)</div>
                    <div class="quick-action-desc">Start python app.py on port 8001</div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    // Enrollment trend line chart (uses real student count + mocked month history)
    const totalStudents = {{ $stats['total_students'] }};
    const baseVal = Math.max(totalStudents - 40, 10);
    const months = ['Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'];
    const enrollData = months.map((m, i) =>
        Math.round(baseVal + (totalStudents - baseVal) * (i / (months.length - 1)) + (Math.random() * 3 - 1.5))
    );
    enrollData[enrollData.length - 1] = totalStudents; // last point = real value

    const ctx = document.getElementById('enrollmentChart').getContext('2d');

    const gradient = ctx.createLinearGradient(0, 0, 0, 220);
    gradient.addColorStop(0, 'rgba(0,82,255,0.18)');
    gradient.addColorStop(1, 'rgba(0,82,255,0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: months,
            datasets: [{
                label: 'Students Enrolled',
                data: enrollData,
                borderColor: '#0052FF',
                borderWidth: 2.5,
                pointBackgroundColor: '#0052FF',
                pointRadius: 4,
                pointHoverRadius: 6,
                fill: true,
                backgroundColor: gradient,
                tension: 0.45,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#0F172A',
                    titleFont: { family: 'Inter', size: 12, weight: '600' },
                    bodyFont: { family: 'Inter', size: 12 },
                    padding: 10,
                    cornerRadius: 8,
                    callbacks: {
                        label: ctx => ` ${ctx.parsed.y} students`
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { font: { family: 'Inter', size: 12 }, color: '#64748B' }
                },
                y: {
                    beginAtZero: false,
                    grid: { color: '#F1F5F9' },
                    ticks: { font: { family: 'Inter', size: 12 }, color: '#64748B' }
                }
            }
        }
    });
});
</script>
@endpush
