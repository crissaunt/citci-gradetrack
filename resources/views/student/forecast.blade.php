@extends('layouts.app')

@section('title', 'My Academic Forecast')
@section('page-title', 'Performance Forecasting')
@section('page-subtitle', '— AI-Powered Insights')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1>My Subject Forecasts</h1>
        <p>AI projections of your performance based on current grades and academic history</p>
    </div>
</div>

@if($forecasts->isEmpty())
<div class="card" style="text-align:center;padding:48px;">
    <i class="fas fa-brain" style="font-size:40px;color:var(--text-dim);display:block;margin-bottom:16px;"></i>
    <h3 style="color:var(--text-muted);font-weight:600;margin-bottom:8px;">No forecasts available</h3>
    <p style="color:var(--text-dim);font-size:13px;">Your instructors have not run predictions for this term yet.</p>
</div>
@else
<div style="display:flex;flex-direction:column;gap:20px;">
    @foreach($forecasts as $f)
    <div class="card" style="{{ $f->is_at_risk ? 'border-color:rgba(239,68,68,0.4);' : '' }}">
        <div class="card-header" style="border-bottom:1px solid var(--border);padding-bottom:14px;margin-bottom:16px;">
            <div>
                <span class="badge badge-primary" style="font-size:12px;margin-bottom:6px;">{{ $f->subject?->code }}</span>
                <div style="font-weight:700;font-size:15px;color:var(--text);">{{ $f->subject?->name }}</div>
                <div class="text-sm text-muted">Instructor: {{ $f->subject?->instructor?->name }}</div>
            </div>
            <span class="badge risk-{{ strtolower($f->risk_level) }}" style="font-size:12px;padding:4px 12px;">{{ $f->risk_level }} Risk</span>
        </div>

        <div class="grid-2">
            <div>
                <div style="font-size:13px;font-weight:600;color:var(--text-muted);margin-bottom:8px;text-transform:uppercase;letter-spacing:0.04em;">At-Risk Probability</div>
                <div style="display:flex;align-items:baseline;gap:8px;margin-bottom:10px;">
                    <span style="font-size:44px;font-weight:800;color:{{ $f->is_at_risk ? 'var(--danger)' : 'var(--success)' }};line-height:1;">
                        {{ round($f->probability * 100) }}%
                    </span>
                </div>
                <div class="progress" style="height:10px;border-radius:5px;">
                    <div class="progress-bar {{ $f->is_at_risk ? 'danger' : 'success' }}" style="width:{{ round($f->probability * 100) }}%"></div>
                </div>
            </div>

            <div style="display:flex;flex-direction:column;justify-content:center;">
                @if($f->is_at_risk)
                <div style="background:rgba(239,68,68,0.08);border:1px solid rgba(239,68,68,0.2);padding:14px 16px;border-radius:10px;">
                    <div style="font-weight:700;color:#f87171;font-size:13px;margin-bottom:6px;display:flex;align-items:center;gap:6px;">
                        <i class="fas fa-exclamation-triangle"></i> Action Recommended
                    </div>
                    <p style="font-size:12.5px;color:var(--text-muted);line-height:1.5;">
                        {{ $f->recommendation ?? 'Speak with your instructor or academic adviser for guidance and support options.' }}
                    </p>
                </div>
                @else
                <div style="background:rgba(34,197,94,0.08);border:1px solid rgba(34,197,94,0.2);padding:14px 16px;border-radius:10px;">
                    <div style="font-weight:700;color:#4ade80;font-size:13px;margin-bottom:6px;display:flex;align-items:center;gap:6px;">
                        <i class="fas fa-check-circle"></i> Doing Well
                    </div>
                    <p style="font-size:12.5px;color:var(--text-muted);line-height:1.5;">
                        Keep up the consistent work! Monitor your grade summaries regularly to maintain your standing.
                    </p>
                </div>
                @endif
            </div>
        </div>

        @if($f->feature_contributions)
        <div style="margin-top:20px;padding-top:16px;border-top:1px solid var(--border);">
            <div style="font-size:12px;font-weight:700;color:var(--text-dim);margin-bottom:10px;text-transform:uppercase;letter-spacing:0.04em;">Key Factors in Prediction</div>
            <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(150px, 1fr));gap:12px;">
                @foreach($f->feature_contributions as $factor => $contribution)
                <div style="background:rgba(255,255,255,0.02);border:1px solid var(--border);border-radius:8px;padding:10px 12px;">
                    <div style="font-size:11px;color:var(--text-muted);margin-bottom:4px;text-transform:capitalize;">{{ str_replace('_', ' ', $factor) }}</div>
                    <div style="font-size:14px;font-weight:700;color:var(--text);">{{ is_numeric($contribution) ? round($contribution, 1).'%' : $contribution }}</div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
    @endforeach
</div>
@endif
@endsection
