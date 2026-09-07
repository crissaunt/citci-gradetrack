@extends('layouts.app')

@section('title', 'At-Risk Analytics — ' . ($college ? $college->code : 'College'))
@section('page-title', 'At-Risk Academic Analytics')
@section('page-subtitle', ($college ? $college->name : 'College') . ' — AI Early-Warning Intelligence')

@section('content')
<div class="content-container">

    {{-- Filter Bar --}}
    <div class="card mb-4">
        <div style="padding: 16px 20px;">
            <form method="GET" action="{{ route('dean.forecasts.index') }}" class="flex items-center gap-3" style="flex-wrap: wrap;">
                <div style="width: 180px;">
                    <select name="department_id" class="form-control" onchange="this.form.submit()">
                        <option value="">All Departments</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>
                                {{ $dept->code }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div style="width: 180px;">
                    <select name="risk_level" class="form-control" onchange="this.form.submit()">
                        <option value="">All Risk Levels</option>
                        <option value="critical" {{ request('risk_level') == 'critical' ? 'selected' : '' }}>Critical (≥85%)</option>
                        <option value="high" {{ request('risk_level') == 'high' ? 'selected' : '' }}>High (≥70%)</option>
                        <option value="moderate" {{ request('risk_level') == 'moderate' ? 'selected' : '' }}>Moderate (≥50%)</option>
                    </select>
                </div>
                <div style="width: 220px;">
                    <select name="subject_id" class="form-control" onchange="this.form.submit()">
                        <option value="">All Subjects</option>
                        @foreach($subjects as $s)
                            <option value="{{ $s->id }}" {{ request('subject_id') == $s->id ? 'selected' : '' }}>
                                {{ $s->code }} — {{ Str::limit($s->name, 20) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Apply</button>
                @if(request()->hasAny(['department_id', 'risk_level', 'subject_id']))
                    <a href="{{ route('dean.forecasts.index') }}" class="btn btn-outline">Clear</a>
                @endif
            </form>
        </div>
    </div>

    {{-- Forecasts Table --}}
    <div class="card">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Program</th>
                        <th>Subject</th>
                        <th>Risk Level</th>
                        <th>Probability</th>
                        <th>Factor Contributions</th>
                        <th>AI Recommendation</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($forecasts as $f)
                    <tr>
                        <td>
                            <div style="font-weight: 600;">{{ $f->student?->name }}</div>
                            <div style="font-size: 11px; color: var(--text-muted); font-family: 'JetBrains Mono', monospace;">{{ $f->student?->student_id }}</div>
                        </td>
                        <td><span class="badge badge-gray">{{ $f->student?->department?->code ?? 'N/A' }}</span></td>
                        <td>
                            <div style="font-weight: 500;">{{ $f->subject?->code }}</div>
                            <div style="font-size: 11px; color: var(--text-muted);">{{ Str::limit($f->subject?->name, 20) }}</div>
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
                            @if(!empty($f->feature_contributions))
                                <div style="font-size: 11px; line-height: 1.4;">
                                    @foreach($f->feature_contributions as $feat => $pct)
                                        <div><strong>{{ str_replace('_', ' ', ucfirst($feat)) }}:</strong> {{ $pct }}%</div>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-muted" style="font-size: 11px;">Standard trend</span>
                            @endif
                        </td>
                        <td style="max-width: 260px;">
                            <div style="font-size: 12px; color: var(--text-secondary);">
                                {{ $f->recommendation ?? 'No intervention recorded' }}
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted" style="padding: 32px;">No prediction records matching your filter criteria.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($forecasts->hasPages())
        <div style="padding: 12px 20px; border-top: 1px solid var(--border);">
            {{ $forecasts->links() }}
        </div>
        @endif
    </div>

</div>
@endsection
