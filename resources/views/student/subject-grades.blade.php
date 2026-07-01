@extends('layouts.app')

@section('title', 'Grades — ' . $subject->code)
@section('page-title', $subject->code)
@section('page-subtitle', '— ' . $subject->name)

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1>{{ $subject->name }}</h1>
        <p>{{ $subject->code }} · Instructor: {{ $subject->instructor?->name }}</p>
    </div>
    <a href="{{ route('student.dashboard') }}" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Back</a>
</div>

@php
    $quarters = [
        1 => '1st Quarter',
        2 => '2nd Quarter',
        3 => '3rd Quarter',
        4 => '4th Quarter',
        'final' => 'Final Grade',
    ];

    $defaultQuarter = 1;
    foreach ($quarters as $key => $label) {
        if (($key === 'final' && isset($summaries['final'])) || ($key !== 'final' && isset($summaries[(string) $key]))) {
            $defaultQuarter = $key;
            break;
        }
    }
@endphp

<div class="tabs" style="border-bottom:1px solid rgba(255,255,255,0.08);margin-bottom:16px;display:flex;gap:4px;flex-wrap:wrap;">
    @foreach($quarters as $key => $label)
        <button class="tab-btn" data-tab="quarter-{{ $key }}" onclick="switchQuarter('{{ $key }}')">{{ $label }}</button>
    @endforeach
</div>

@foreach($quarters as $key => $label)
    @php $isFinal = $key === 'final'; @endphp
    <div id="quarter-{{ $key }}" class="quarter-panel" style="display: {{ $key === $defaultQuarter ? 'block' : 'none' }};">

        <div class="stat-grid" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:16px; margin-bottom:20px;">
            @php $summary = $isFinal ? ($summaries->get('final') ?? null) : ($summaries->get((string) $key) ?? null); @endphp
            @if(!$isFinal)
            <div class="stat-card" style="position:relative; display:flex; flex-direction:column; justify-content:center; padding:16px;">
                <div style="font-size:11px;font-weight:700;color:var(--text-muted);text-transform:uppercase;margin-bottom:8px;">{{ $label }}</div>
                @if($summary)
                    <div class="stat-value" style="font-size:28px;">{{ (int) $summary->final_grade }}</div>
                    <div class="text-sm" style="color:var(--text-muted);margin-top:4px;">{{ $summary->grade_equivalent }}</div>
                    <span class="badge {{ $summary->is_passing ? 'badge-success' : 'badge-danger' }}" style="position:absolute;top:12px;right:12px;font-size:10px;">
                        {{ $summary->is_passing ? 'Passed' : 'Failed' }}
                    </span>
                @else
                    <div class="stat-value text-muted" style="font-size:28px;">—</div>
                    <div class="text-sm text-muted" style="margin-top:4px;">No grades yet</div>
                @endif
            </div>
            @endif

            @php $forecastItem = $isFinal ? ($forecastsByQuarter->get('final') ?? null) : ($forecastsByQuarter->get($key) ?? null); @endphp
            @if($forecastItem)
            <div class="stat-card" style="position:relative; display:flex; flex-direction:column; justify-content:center; padding:16px; border-color:{{ $forecastItem->is_at_risk ? 'rgba(239,68,68,0.4)' : 'rgba(34,197,94,0.3)' }};">
                <div style="font-size:11px;font-weight:700;color:var(--text-muted);text-transform:uppercase;margin-bottom:8px;">AI Forecast</div>
                <div class="stat-value" style="font-size:28px;color:{{ $forecastItem->is_at_risk ? 'var(--danger)' : 'var(--success)' }};">{{ round($forecastItem->probability * 100) }}%</div>
                <div class="text-sm" style="color:var(--text-muted);margin-top:4px;">{{ $forecastItem->risk_level }} Risk</div>
                <span class="badge {{ $forecastItem->is_at_risk ? 'badge-danger' : 'badge-success' }}" style="position:absolute;top:12px;right:12px;font-size:10px;">
                    {{ $forecastItem->is_at_risk ? 'At Risk' : 'On Track' }}
                </span>
            </div>
            @endif
        </div>

        @if($forecastItem && $forecastItem->recommendation)
        <div class="card" style="margin-bottom:16px;">
            <div class="card-header">
                <div class="card-title">
                    <i class="fas fa-lightbulb" style="margin-right:8px;color:var(--warning);"></i>
                    Recommendation
                </div>
            </div>
            <div style="font-size:13px;color:var(--text-muted);padding:8px 12px;background:rgba(255,255,255,0.04);border-radius:8px;border-left:3px solid {{ $forecastItem->is_at_risk ? 'var(--danger)' : 'var(--success)' }};">
                {{ $forecastItem->recommendation }}
            </div>
        </div>
        @endif

        @foreach($categories as $category)
            @php
                $filtered = $category->assessments->filter(function ($assessment) use ($key, $isFinal) {
                    if ($isFinal) {
                        return $assessment->quarter === null || (int) $assessment->quarter === 5;
                    }
                    return (int) $assessment->quarter === (int) $key;
                });
            @endphp
            <div class="card" style="margin-bottom:16px;">
                <div class="card-header">
                    <div>
                        <div class="card-title">{{ $category->name }}</div>
                        <div class="card-subtitle">Weight: {{ $category->weight }}%</div>
                    </div>
                </div>
                @if($filtered->isEmpty())
                <p class="text-muted text-sm">No assessments for this quarter.</p>
                @else
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Assessment</th>
                                <th>Date</th>
                                <th>Your Score</th>
                                <th>Total</th>
                                <th>Percentage</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $catEarned = 0; $catTotal = 0; @endphp
                            @foreach($filtered as $assessment)
                            @php
                                $grade = $assessment->grades->first();
                                $score = $grade ? (float) $grade->score : null;
                                $pct   = ($score !== null && $assessment->total_score > 0) ? round($score / $assessment->total_score * 100, 1) : null;
                                if ($score !== null) { $catEarned += $score; $catTotal += $assessment->total_score; }
                            @endphp
                            <tr>
                                <td style="font-weight:600;">
                                    {{ $assessment->name }}
                                    <span class="badge badge-gray" style="font-size:10px;padding:2px 6px;margin-left:6px;background:rgba(255,255,255,0.06);color:var(--text-muted);">Q{{ $assessment->quarter }}</span>
                                </td>
                                <td class="text-muted text-sm">{{ $assessment->date_given?->format('M d, Y') ?? '—' }}</td>
                                <td>
                                    @if($score !== null)
                                    <span style="font-weight:700;font-size:15px;">{{ number_format($score, 2) }}</span>
                                    @else
                                    <span class="badge badge-gray">Not yet graded</span>
                                    @endif
                                </td>
                                <td class="text-muted">{{ number_format($assessment->total_score, 0) }}</td>
                                <td>
                                    @if($pct !== null)
                                    <div style="display:flex;align-items:center;gap:8px;">
                                        <div class="progress" style="width:70px;">
                                            <div class="progress-bar {{ $pct >= 75 ? 'success' : 'danger' }}" style="width:{{ $pct }}%"></div>
                                        </div>
                                        <span class="{{ $pct >= 75 ? '' : 'text-muted' }}" style="font-weight:600;">{{ $pct }}%</span>
                                    </div>
                                    @else
                                    <span class="text-muted">—</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr style="background:rgba(255,255,255,0.04);">
                                <td colspan="2" style="font-weight:700;padding:10px 14px;">Category Total</td>
                                <td style="font-weight:700;">{{ number_format($catEarned, 2) }}</td>
                                <td style="font-weight:700;">{{ number_format($catTotal, 0) }}</td>
                                <td style="font-weight:700;">
                                    @if($catTotal > 0)
                                    {{ round($catEarned / $catTotal * 100, 1) }}%
                                    @else —
                                    @endif
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                @endif
            </div>
        @endforeach
    </div>
    @endforeach
</div>
<script>
function switchQuarter(key) {
    document.querySelectorAll('.quarter-panel').forEach(el => el.style.display = 'none');
    const panel = document.getElementById('quarter-' + key);
    if (panel) panel.style.display = 'block';
    document.querySelectorAll('.tab-btn').forEach(btn => {
        const isActive = btn.dataset.tab === 'quarter-' + key;
        btn.classList.toggle('active', isActive);
    });
}
</script>
@endsection
