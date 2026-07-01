{{-- Shared forecast results table partial --}}
{{-- $forecasts: collection of Forecast models --}}
<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Risk Level</th>
                    <th>At-Risk Probability</th>
                    <th>Feature Contributions</th>
                    <th>Recommendation</th>
                    <th>Last Run</th>
                </tr>
            </thead>
            <tbody>
                @foreach($forecasts as $f)
                <tr>
                    <td>
                        <div style="font-weight:600;">{{ $f->student?->name }}</div>
                        <div class="text-sm text-muted">{{ $f->student?->student_id ?? 'N/A' }}</div>
                    </td>
                    <td>
                        <span class="badge risk-{{ strtolower($f->risk_level) }}">
                            {{ $f->risk_level }}
                        </span>
                    </td>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px;">
                            <div class="progress" style="width:90px;">
                                <div class="progress-bar {{ $f->probability >= 0.85 ? 'danger' : ($f->probability >= 0.70 ? 'warning' : ($f->probability >= 0.50 ? 'primary' : 'success')) }}"
                                     style="width:{{ round($f->probability * 100) }}%"></div>
                            </div>
                            <span style="font-weight:700;font-size:14px;">{{ round($f->probability * 100) }}%</span>
                        </div>
                    </td>
                    <td style="max-width:200px;">
                        @if($f->feature_contributions)
                            @foreach($f->feature_contributions as $feature => $value)
                            <div class="text-sm" style="display:flex;justify-content:space-between;margin-bottom:2px;">
                                <span style="color:var(--text-muted);">{{ str_replace('_', ' ', $feature) }}</span>
                                <span style="font-weight:600;">{{ is_numeric($value) ? round($value, 1).'%' : $value }}</span>
                            </div>
                            @endforeach
                        @else
                            <span class="text-muted text-sm">—</span>
                        @endif
                    </td>
                    <td style="max-width:220px;font-size:12.5px;color:var(--text-muted);">
                        {{ $f->recommendation ?? '—' }}
                    </td>
                    <td class="text-sm text-muted">{{ $f->updated_at?->diffForHumans() }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
