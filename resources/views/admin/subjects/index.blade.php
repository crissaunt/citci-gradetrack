@extends('layouts.app')

@section('title', 'Subjects')
@section('page-title', 'Subjects')
@section('page-subtitle', '— Academic Subject Management')

@push('styles')
<style>
    .subjects-filter-bar {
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
    .subjects-filter-bar .form-control { height: 38px; font-size: 13px; border-radius: var(--radius-sm); }
    .subject-code-badge {
        font-family: 'JetBrains Mono', monospace;
        font-size: 11.5px;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 6px;
        background: rgba(0,82,255,0.08);
        color: var(--accent);
        border: 1px solid rgba(0,82,255,0.2);
        letter-spacing: 0.03em;
    }
    .pagination-wrap {
        padding: 14px 20px;
        border-top: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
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
            <span>Subjects</span>
        </div>
        <h1 style="margin-top:6px;">Subjects</h1>
        <p style="color:var(--text-muted);font-size:13.5px;margin-top:3px;">Manage all academic subjects and class assignments</p>
    </div>
    <a href="{{ route('admin.subjects.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add Subject
    </a>
</div>

{{-- ── Filters ─────────────────────────────────────────────── --}}
<form method="GET" action="{{ route('admin.subjects.index') }}">
    <div class="subjects-filter-bar">
        <div style="flex:1;min-width:200px;">
            <input type="text" name="search" class="form-control"
                   placeholder="Search by code or name…" value="{{ request('search') }}">
        </div>
        <select name="department_id" class="form-control" style="width:220px;">
            <option value="">All Departments</option>
            @foreach($departments as $dept)
            <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-primary" style="height:38px;padding:0 18px;">
            <i class="fas fa-search"></i> Search
        </button>
        @if(request()->hasAny(['search', 'department_id']))
        <a href="{{ route('admin.subjects.index') }}" class="btn btn-outline" style="height:38px;padding:0 16px;">
            <i class="fas fa-times"></i> Clear
        </a>
        @endif
    </div>
</form>

{{-- ── Subjects Table ───────────────────────────────────────── --}}
<div class="user-table-card" style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius);overflow:hidden;">
    <div style="display:flex;align-items:center;justify-content:space-between;padding:16px 20px;border-bottom:1px solid var(--border);">
        <div style="display:flex;align-items:center;">
            <span style="font-size:14px;font-weight:700;color:var(--text);">All Subjects</span>
            <span style="font-family:'JetBrains Mono',monospace;font-size:11px;color:var(--text-muted);background:var(--muted);padding:3px 9px;border-radius:20px;margin-left:8px;">{{ $subjects->total() }}</span>
        </div>
        <span style="font-size:12px;color:var(--text-muted);">Showing {{ $subjects->firstItem() }}–{{ $subjects->lastItem() }} of {{ $subjects->total() }}</span>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Subject Name</th>
                    <th>Units</th>
                    <th>Instructor</th>
                    <th>Department</th>
                    <th>Semester</th>
                    <th>Status</th>
                    <th style="text-align:right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($subjects as $subject)
                <tr>
                    <td>
                        <span class="subject-code-badge">{{ $subject->code }}</span>
                    </td>
                    <td>
                        <div style="font-weight:600;font-size:13.5px;">{{ $subject->name }}</div>
                        @if($subject->description)
                        <div class="text-sm text-muted" style="max-width:220px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $subject->description }}</div>
                        @endif
                    </td>
                    <td class="text-muted text-sm" style="font-family:'JetBrains Mono',monospace;">{{ $subject->units }}</td>
                    <td>
                        @if($subject->instructor)
                        <div style="display:flex;align-items:center;gap:8px;">
                            <div style="width:28px;height:28px;border-radius:50%;background:linear-gradient(135deg,#0891b2,#22d3ee);display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;color:#fff;flex-shrink:0;">
                                {{ strtoupper(substr($subject->instructor->name, 0, 1)) }}
                            </div>
                            <span style="font-size:13px;font-weight:500;">{{ $subject->instructor->name }}</span>
                        </div>
                        @else
                        <span class="text-muted text-sm">Unassigned</span>
                        @endif
                    </td>
                    <td class="text-muted text-sm">{{ $subject->department?->name ?? '—' }}</td>
                    <td class="text-muted text-sm">{{ $subject->semester?->name ?? '—' }}</td>
                    <td>
                        <span class="badge {{ $subject->is_active ? 'badge-success' : 'badge-danger' }}">
                            <i class="fas {{ $subject->is_active ? 'fa-check-circle' : 'fa-ban' }}" style="font-size:9px;margin-right:3px;"></i>
                            {{ $subject->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>
                        <div style="display:flex;gap:5px;justify-content:flex-end;">
                            <a href="{{ route('instructor.gradebook.show', $subject) }}"
                               class="btn btn-outline btn-sm" title="View Gradebook">
                                <i class="fas fa-table"></i>
                            </a>
                            <a href="{{ route('admin.subjects.edit', $subject) }}"
                               class="btn btn-outline btn-sm" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.subjects.destroy', $subject) }}" method="POST"
                                  style="display:inline;"
                                  onsubmit="return confirm('Deactivate \'{{ addslashes($subject->code) }}\'?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-warning btn-sm" title="Deactivate">
                                    <i class="fas fa-ban"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8">
                        <div class="empty-state">
                            <i class="fas fa-book-open"></i>
                            No subjects found.
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrap">
        <span class="text-sm">Page {{ $subjects->currentPage() }} of {{ $subjects->lastPage() }}</span>
        {{ $subjects->withQueryString()->links() }}
    </div>
</div>

@endsection
