@extends('layouts.app')

@section('title', 'Forecasts — ' . $subject->code)
@section('page-title', 'Forecasts')
@section('page-subtitle', '— ' . $subject->code . ' ' . $subject->name)

@section('content')

@php
    $quarterLabels = [1 => '1st Quarter', 2 => '2nd Quarter', 3 => '3rd Quarter', 4 => '4th Quarter'];
    $activeQuarter = session('active_quarter', 'whole');
@endphp

<style>
.forecast-tabs {
    display: flex;
    gap: 0;
    border-bottom: 2px solid var(--border-color, #2a2a3a);
    margin-bottom: 24px;
    flex-wrap: wrap;
}
.forecast-tab-btn {
    padding: 10px 22px;
    font-size: 13.5px;
    font-weight: 600;
    color: var(--text-muted, #888);
    background: none;
    border: none;
    border-bottom: 3px solid transparent;
    cursor: pointer;
    transition: all 0.18s;
    letter-spacing: 0.02em;
    margin-bottom: -2px;
}
.forecast-tab-btn:hover { color: var(--primary, #6c63ff); }
.forecast-tab-btn.active {
    color: var(--primary, #6c63ff);
    border-bottom-color: var(--primary, #6c63ff);
    background: rgba(108,99,255,0.06);
    border-radius: 6px 6px 0 0;
}
.forecast-panel { display: none; }
.forecast-panel.active { display: block; }

.run-form {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 20px;
    background: var(--card-bg, #1e1e2e);
    border: 1px solid var(--border-color, #2a2a3a);
    border-radius: 10px;
    padding: 14px 18px;
}
.run-form p { margin: 0; font-size: 13px; color: var(--text-muted, #888); flex: 1; }

.risk-critical { background: #ff4d4f22; color: #ff4d4f; border: 1px solid #ff4d4f55; }
.risk-high     { background: #ff7a0022; color: #ff7a00; border: 1px solid #ff7a0055; }
.risk-moderate { background: #faad1422; color: #faad14; border: 1px solid #faad1455; }
.risk-low      { background: #52c41a22; color: #52c41a; border: 1px solid #52c41a55; }
.badge { padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 700; }

.empty-state {
    text-align: center; padding: 48px 20px;
    color: var(--text-dim, #555);
}
.empty-state i { font-size: 38px; margin-bottom: 14px; display: block; }
</style>

<div class="page-header">
    <div class="page-header-left">
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:4px;">
            <h1 style="margin:0;">Forecast Results</h1>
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
        <p>AI-powered at-risk classification for {{ $subject->name }}</p>
    </div>
    <a href="{{ route('instructor.gradebook.show', $subject) }}" class="btn btn-outline">
        <i class="fas fa-arrow-left"></i> Back to Gradebook
    </a>
</div>



{{-- Tab Navigation --}}
<div class="forecast-tabs" id="forecastTabs">
    <button class="forecast-tab-btn {{ $activeQuarter === 'whole' ? 'active' : '' }}" onclick="switchTab('whole')">
        <i class="fas fa-layer-group"></i> Whole Semester
    </button>
    @foreach($quarterLabels as $q => $label)
    <button class="forecast-tab-btn {{ $activeQuarter == $q ? 'active' : '' }}" onclick="switchTab({{ $q }})">
        {{ $label }}
    </button>
    @endforeach
</div>

{{-- ═══ Whole Semester Panel ═══ --}}
<div class="forecast-panel {{ $activeQuarter === 'whole' ? 'active' : '' }}" id="panel-whole">
    <div class="run-form">
        <p><i class="fas fa-brain" style="margin-right:6px;color:var(--primary,#6c63ff);"></i>
            Run a <strong>Whole Semester</strong> forecast based on all assessments combined.
        </p>
        <div>
            @if($mlServiceOnline)
                <button type="button" class="btn btn-warning" onclick="runForecastWithModal('{{ route('instructor.forecasts.run', $subject) }}', {})">
                    <i class="fas fa-bolt"></i> Run Semester Forecast
                </button>
            @else
                <button type="button" class="btn btn-warning" disabled style="opacity:0.6;cursor:not-allowed;" title="Flask Machine Learning service is offline on port 8001">
                    <i class="fas fa-ban"></i> Service Offline
                </button>
            @endif
        </div>
    </div>
    @if($wholeForecasts->isEmpty())
        <div class="card empty-state">
            <i class="fas fa-brain"></i>
            <h3 style="font-weight:600;margin-bottom:6px;">No semester forecast yet</h3>
            <p style="font-size:13px;">Click "Run Semester Forecast" above to generate predictions.</p>
        </div>
    @else
        @include('instructor._forecast_table', ['forecasts' => $wholeForecasts])
    @endif
</div>

{{-- ═══ Per-Quarter Panels ═══ --}}
@foreach($quarterLabels as $q => $label)
<div class="forecast-panel {{ $activeQuarter == $q ? 'active' : '' }}" id="panel-{{ $q }}">
    <div class="run-form">
        <p><i class="fas fa-calendar-check" style="margin-right:6px;color:var(--primary,#6c63ff);"></i>
            Run a <strong>{{ $label }}</strong> forecast based on {{ $label }} assessments only.
        </p>
        <div>
            @if($mlServiceOnline)
                <button type="button" class="btn btn-primary" onclick="runForecastWithModal('{{ route('instructor.forecasts.run', $subject) }}', { quarter: {{ $q }} })">
                    <i class="fas fa-bolt"></i> Run Q{{ $q }} Forecast
                </button>
            @else
                <button type="button" class="btn btn-primary" disabled style="opacity:0.6;cursor:not-allowed;" title="Flask Machine Learning service is offline on port 8001">
                    <i class="fas fa-ban"></i> Service Offline
                </button>
            @endif
        </div>
    </div>
    @if(($quarterForecasts[$q] ?? collect())->isEmpty())
        <div class="card empty-state">
            <i class="fas fa-chart-line"></i>
            <h3 style="font-weight:600;margin-bottom:6px;">No {{ $label }} forecast yet</h3>
            <p style="font-size:13px;">Click "Run Q{{ $q }} Forecast" above to generate predictions for this quarter.</p>
        </div>
    @else
        @include('instructor._forecast_table', ['forecasts' => $quarterForecasts[$q]])
    @endif
</div>
@endforeach

<script>
function switchTab(key) {
    document.querySelectorAll('.forecast-tab-btn').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.forecast-panel').forEach(p => p.classList.remove('active'));
    document.getElementById('panel-' + key).classList.add('active');
    document.querySelectorAll('.forecast-tab-btn').forEach(b => {
        if (b.getAttribute('onclick') === `switchTab('${key}')` || b.getAttribute('onclick') === `switchTab(${key})`) {
            b.classList.add('active');
        }
    });
}
</script>

@endsection
