@extends('layouts.app')

@section('title', 'Reports')
@section('page-title', 'Reports & Export')
@section('page-subtitle', '— Generate grade and forecast reports')

@section('content')
<div class="breadcrumb">
    <span>Reports</span>
</div>

<div class="page-header">
    <div>
        <h1>Reports & Export</h1>
        <p>Select a report type and subject to generate downloadable files.</p>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
@endif
@if(session('error'))
<div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
@endif

<div class="card" style="margin-bottom:24px;">
    <div class="card-header">
        <div>
            <div class="card-title"><i class="fas fa-filter" style="color:var(--primary);margin-right:8px;"></i>Filters</div>
            <div class="card-subtitle">Choose a subject or class to scope the report</div>
        </div>
    </div>
    <form method="GET" action="{{ route('reports.index') }}" class="flex gap-3 items-center" style="flex-wrap:wrap;">
        <select name="subject_id" class="form-control" style="width:240px;">
            <option value="">All Subjects</option>
            @foreach($subjects as $sub)
            <option value="{{ $sub->id }}" {{ request('subject_id') == $sub->id ? 'selected' : '' }}>{{ $sub->code }} — {{ $sub->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Apply</button>
        @if(request()->has('subject_id'))
        <a href="{{ route('reports.index') }}" class="btn btn-outline"><i class="fas fa-times"></i> Clear</a>
        @endif
    </form>
</div>

<div class="stat-grid" style="grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));">
    @foreach($reportTypes as $report)
    <form action="{{ route('reports.export', $report['id']) }}" method="GET" style="display:contents;">
        <div class="card" style="cursor:pointer;transition:all 0.2s;display:flex;flex-direction:column;justify-content:space-between;">
            <div>
                <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;">
                    <div class="stat-icon blue"><i class="{{ $report['icon'] }}"></i></div>
                    <div>
                        <div class="card-title" style="margin-bottom:2px;">{{ $report['label'] }}</div>
                        <div class="badge badge-gray" style="font-size:10px;">{{ $report['format'] }}</div>
                    </div>
                </div>
                <p class="text-sm text-muted" style="line-height:1.5;">{{ $report['desc'] }}</p>
            </div>
            <div style="margin-top:16px;padding-top:14px;border-top:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;gap:10px;">
                <input type="hidden" name="subject_id" value="{{ request('subject_id') }}">
                <span class="text-xs text-muted">Ready to export</span>
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="fas fa-download"></i> Export
                </button>
            </div>
        </div>
    </form>
    @endforeach
</div>
@endsection
