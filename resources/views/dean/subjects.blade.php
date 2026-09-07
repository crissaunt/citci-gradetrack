@extends('layouts.app')

@section('title', 'College Subjects — ' . ($college ? $college->code : 'College'))
@section('page-title', 'College Subjects & Courses')
@section('page-subtitle', ($college ? $college->name : 'College') . ' — Curriculum & Subject Allocation')

@section('content')
<div class="content-container">

    {{-- Filter Bar --}}
    <div class="card mb-4">
        <div style="padding: 16px 20px;">
            <form method="GET" action="{{ route('dean.subjects') }}" class="flex items-center gap-3" style="flex-wrap: wrap;">
                <div style="flex: 1; min-width: 200px;">
                    <input type="text" name="search" class="form-control" placeholder="Search subject code or title..." value="{{ request('search') }}">
                </div>
                <div style="width: 200px;">
                    <select name="department_id" class="form-control" onchange="this.form.submit()">
                        <option value="">All Departments</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>
                                {{ $dept->code }} — {{ $dept->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Filter</button>
                @if(request()->hasAny(['search', 'department_id']))
                    <a href="{{ route('dean.subjects') }}" class="btn btn-outline">Clear</a>
                @endif
            </form>
        </div>
    </div>

    {{-- Subjects Table --}}
    <div class="card">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Subject Title</th>
                        <th>Department</th>
                        <th>Units</th>
                        <th>Assigned Instructor</th>
                        <th>Semester</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subjects as $subj)
                    <tr>
                        <td><strong><span class="badge badge-primary">{{ $subj->code }}</span></strong></td>
                        <td>
                            <div style="font-weight: 600;">{{ $subj->name }}</div>
                            <div style="font-size: 12px; color: var(--text-muted);">{{ Str::limit($subj->description, 50) }}</div>
                        </td>
                        <td><span class="badge badge-gray">{{ $subj->department?->code ?? 'N/A' }}</span></td>
                        <td><strong>{{ $subj->units }}</strong> units</td>
                        <td>
                            @if($subj->instructor)
                                <div style="font-weight: 500;">{{ $subj->instructor->name }}</div>
                                <div style="font-size: 11px; color: var(--text-muted);">{{ $subj->instructor->email }}</div>
                            @else
                                <span class="text-muted" style="font-style: italic;">Unassigned</span>
                            @endif
                        </td>
                        <td>{{ $subj->semester?->name ?? 'Current' }}</td>
                        <td>
                            <span class="badge {{ $subj->is_active ? 'badge-success' : 'badge-danger' }}">
                                {{ $subj->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted" style="padding: 32px;">No subjects found for this college.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($subjects->hasPages())
        <div style="padding: 12px 20px; border-top: 1px solid var(--border);">
            {{ $subjects->links() }}
        </div>
        @endif
    </div>

</div>
@endsection
