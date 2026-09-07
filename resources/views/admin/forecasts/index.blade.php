@extends('layouts.app')

@section('title', 'Academic Forecasts')
@section('page-title', 'Academic Forecasts')
@section('page-subtitle', '— AI-Powered At-Risk Detection')

@push('styles')
<style>
    .forecast-filter-bar {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 16px 20px;
        margin-bottom: 16px;
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        align-items: center;
    }
    .forecast-filter-bar .form-control { height: 38px; font-size: 13px; border-radius: var(--radius-sm); }
    .risk-summary-bar {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
        margin-bottom: 20px;
    }
    .risk-summary-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 16px 18px;
        display: flex;
        align-items: center;
        gap: 14px;
    }
    .risk-summary-icon {
        width: 38px; height: 38px;
        border-radius: var(--radius-sm);
        display: flex; align-items: center; justify-content: center;
        font-size: 15px; flex-shrink: 0;
    }
    .risk-summary-icon.crit  { background: rgba(220,38,38,0.1); color: var(--danger); }
    .risk-summary-icon.high  { background: rgba(234,88,12,0.1); color: #ea580c; }
    .risk-summary-icon.mod   { background: rgba(217,119,6,0.1); color: #d97706; }
    .risk-summary-value { font-family:'Calistoga',Georgia,serif; font-size:28px; line-height:1; color:var(--text); }
    .risk-summary-label { font-size:12px; color:var(--text-muted); margin-top:2px; }

    .student-mini-avatar {
        width: 30px; height: 30px;
        border-radius: 50%;
        background: var(--gradient-accent);
        display: flex; align-items: center; justify-content: center;
        font-size: 11px; font-weight: 700; color: #fff;
        flex-shrink: 0;
    }
    .pagination-wrap {
        padding: 14px 20px; border-top: 1px solid var(--border);
        display: flex; align-items: center; justify-content: space-between; gap: 12px;
    }
    .pagination-wrap .text-sm { font-size: 12.5px; color: var(--text-muted); }
    .pagination-wrap nav { display: flex; gap: 4px; }
    .pagination-wrap a,
    .pagination-wrap span[aria-current] span,
    .pagination-wrap span.relative > span:not([aria-current]) {
        display: inline-flex; align-items: center; justify-content: center;
        min-width: 32px; height: 32px; border-radius: var(--radius-sm);
        font-size: 13px; padding: 0 8px;
        border: 1px solid var(--border); background: var(--bg-card);
        color: var(--text-muted); text-decoration: none; transition: all 0.15s;
    }
    .pagination-wrap a:hover { border-color: var(--accent); color: var(--accent); }
    .pagination-wrap span[aria-current] span {
        background: var(--gradient-accent); border-color: var(--accent); color: #fff; font-weight: 700;
    }
</style>
@endpush

@section('content')

{{-- ── Page Header ─────────────────────────────────────────── --}}
<div class="page-header" style="margin-bottom:20px;">
    <div class="page-header-left">
        <div class="breadcrumb">
            <span>Admin</span>
            <i class="fas fa-chevron-right" style="font-size:9px;"></i>
            <span>Forecasting</span>
        </div>
        <div style="display:flex;align-items:center;gap:12px;margin-top:6px;">
            <h1 style="margin:0;">Forecasting Dashboard</h1>
            @if($mlServiceOnline)
                <span class="badge" style="background:rgba(22,163,74,0.12);color:#16a34a;border:1px solid rgba(22,163,74,0.3);font-size:12px;padding:4px 10px;">
                    <i class="fas fa-circle" style="font-size:7px;margin-right:4px;color:#16a34a;"></i> ML Service Online (Port 8001)
                </span>
            @else
                <span class="badge" style="background:rgba(220,38,38,0.12);color:#dc2626;border:1px solid rgba(220,38,38,0.3);font-size:12px;padding:4px 10px;">
                    <i class="fas fa-circle" style="font-size:7px;margin-right:4px;color:#dc2626;"></i> Service Offline
                </span>
            @endif
        </div>
        <p style="color:var(--text-muted);font-size:13.5px;margin-top:3px;">Machine-learning predictions and at-risk student classification</p>
    </div>
    <div>
        @if($mlServiceOnline)
            <button type="button" class="btn btn-primary"
                    onclick="runForecastWithModal('{{ route('admin.forecasts.run-batch') }}', {})">
                <i class="fas fa-brain"></i> Run Batch Forecast
            </button>
        @else
            <button type="button" class="btn btn-primary" disabled style="opacity:0.6;cursor:not-allowed;" title="Flask Machine Learning service is offline on port 8001">
                <i class="fas fa-ban"></i> Service Offline
            </button>
        @endif
    </div>
</div>



{{-- ── Risk Summary Cards ────────────────────────────────────── --}}
<div class="risk-summary-bar">
    <div class="risk-summary-card">
        <div class="risk-summary-icon crit"><i class="fas fa-exclamation-triangle"></i></div>
        <div>
            <div class="risk-summary-value" style="color:var(--danger);">
                {{ $forecasts->where('risk_level', 'Critical')->count() }}
            </div>
            <div class="risk-summary-label">Critical Risk Students</div>
        </div>
    </div>
    <div class="risk-summary-card">
        <div class="risk-summary-icon high"><i class="fas fa-fire-alt"></i></div>
        <div>
            <div class="risk-summary-value" style="color:#ea580c;">
                {{ $forecasts->where('risk_level', 'High')->count() }}
            </div>
            <div class="risk-summary-label">High Risk Students</div>
        </div>
    </div>
    <div class="risk-summary-card">
        <div class="risk-summary-icon mod"><i class="fas fa-exclamation-circle"></i></div>
        <div>
            <div class="risk-summary-value" style="color:#d97706;">
                {{ $forecasts->where('risk_level', 'Moderate')->count() }}
            </div>
            <div class="risk-summary-label">Moderate Risk Students</div>
        </div>
    </div>
</div>

{{-- ── Filters ─────────────────────────────────────────────── --}}
<form method="GET" action="{{ route('admin.forecasts.index') }}">
    <div class="forecast-filter-bar">
        <select name="risk_level" class="form-control" style="width:190px;">
            <option value="">All Risk Levels</option>
            <option value="critical" {{ request('risk_level') === 'critical' ? 'selected' : '' }}>🔴 Critical (≥85%)</option>
            <option value="high"     {{ request('risk_level') === 'high'     ? 'selected' : '' }}>🟠 High (≥70%)</option>
            <option value="moderate" {{ request('risk_level') === 'moderate' ? 'selected' : '' }}>🟡 Moderate (≥50%)</option>
        </select>
        <select name="subject_id" class="form-control" style="flex:1;min-width:200px;max-width:280px;">
            <option value="">All Subjects</option>
            @foreach($subjects as $sub)
            <option value="{{ $sub->id }}" {{ request('subject_id') == $sub->id ? 'selected' : '' }}>
                {{ $sub->code }} — {{ $sub->name }}
            </option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-primary" style="height:38px;padding:0 18px;">
            <i class="fas fa-filter"></i> Filter
        </button>
        @if(request()->hasAny(['risk_level', 'subject_id']))
        <a href="{{ route('admin.forecasts.index') }}" class="btn btn-outline" style="height:38px;padding:0 16px;">
            <i class="fas fa-times"></i> Clear
        </a>
        @endif
    </div>
</form>

{{-- ── Forecasts Table ──────────────────────────────────────── --}}
<div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius);overflow:hidden;">
    <div style="display:flex;align-items:center;justify-content:space-between;padding:16px 20px;border-bottom:1px solid var(--border);">
        <div style="display:flex;align-items:center;">
            <span style="font-size:14px;font-weight:700;color:var(--text);">All At-Risk Forecasts</span>
            <span style="font-family:'JetBrains Mono',monospace;font-size:11px;color:var(--text-muted);background:var(--muted);padding:3px 9px;border-radius:20px;margin-left:8px;">{{ $forecasts->total() }}</span>
        </div>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Subject</th>
                    <th>Risk Level</th>
                    <th>Probability</th>
                    <th>Recommendation</th>
                    <th>Last Updated</th>
                </tr>
            </thead>
            <tbody>
                @forelse($forecasts as $f)
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px;">
                            <div class="student-mini-avatar">{{ strtoupper(substr($f->student?->name ?? '?', 0, 1)) }}</div>
                            <div>
                                <div style="font-weight:600;font-size:13px;">{{ $f->student?->name }}</div>
                                <div class="text-sm text-muted" style="font-family:'JetBrains Mono',monospace;font-size:11px;">{{ $f->student?->student_id ?? 'N/A' }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div style="display:flex;align-items:center;gap:8px;">
                            <span style="font-family:'JetBrains Mono',monospace;font-size:11.5px;font-weight:600;padding:3px 8px;border-radius:5px;background:rgba(0,82,255,0.08);color:var(--accent);">{{ $f->subject?->code }}</span>
                        </div>
                        <div class="text-sm text-muted" style="margin-top:2px;">{{ $f->subject?->name }}</div>
                    </td>
                    <td>
                        <span class="badge risk-{{ strtolower($f->risk_level) }}">{{ $f->risk_level }}</span>
                    </td>
                    <td>
                        <div style="display:flex;align-items:center;gap:8px;">
                            <div class="progress" style="width:80px;">
                                <div class="progress-bar {{ $f->probability >= 0.85 ? 'danger' : ($f->probability >= 0.70 ? 'warning' : 'primary') }}"
                                     style="width:{{ round($f->probability * 100) }}%"></div>
                            </div>
                            <span style="font-weight:700;font-size:13px;min-width:32px;">{{ round($f->probability * 100) }}%</span>
                        </div>
                    </td>
                    <td style="max-width:240px;font-size:12.5px;color:var(--text-muted);line-height:1.4;">
                        {{ Str::limit($f->recommendation, 90) ?? '—' }}
                    </td>
                    <td class="text-sm text-muted">{{ $f->updated_at?->diffForHumans() }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">
                        <div class="empty-state">
                            <i class="fas fa-brain"></i>
                            No forecasts yet. Run the batch forecast to generate predictions.
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrap">
        <span class="text-sm">Page {{ $forecasts->currentPage() }} of {{ $forecasts->lastPage() }}</span>
        {{ $forecasts->withQueryString()->links() }}
    </div>
</div>

@endsection
