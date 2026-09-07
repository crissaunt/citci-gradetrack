@extends('layouts.app')

@section('title', 'Enrolled Students — ' . ($college ? $college->code : 'College'))
@section('page-title', 'Enrolled Students')
@section('page-subtitle', ($college ? $college->name : 'College') . ' — Student Roster & Program Status')

@section('content')
<div class="content-container">

    {{-- Filter Bar --}}
    <div class="card mb-4">
        <div style="padding: 16px 20px;">
            <form method="GET" action="{{ route('dean.students') }}" class="flex items-center gap-3" style="flex-wrap: wrap;">
                <div style="flex: 1; min-width: 200px;">
                    <input type="text" name="search" class="form-control" placeholder="Search student name or ID..." value="{{ request('search') }}">
                </div>
                <div style="width: 180px;">
                    <select name="department_id" class="form-control" onchange="this.form.submit()">
                        <option value="">All Programs</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>
                                {{ $dept->code }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div style="width: 140px;">
                    <select name="year_level" class="form-control" onchange="this.form.submit()">
                        <option value="">All Years</option>
                        @foreach(['1st', '2nd', '3rd', '4th'] as $yr)
                            <option value="{{ $yr }}" {{ request('year_level') == $yr ? 'selected' : '' }}>{{ $yr }} Year</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Filter</button>
                @if(request()->hasAny(['search', 'department_id', 'year_level']))
                    <a href="{{ route('dean.students') }}" class="btn btn-outline">Clear</a>
                @endif
            </form>
        </div>
    </div>

    {{-- Students Table --}}
    <div class="card">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Student ID</th>
                        <th>Student Name</th>
                        <th>Program</th>
                        <th>Year Level</th>
                        <th>Enrolled Courses</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $stud)
                    <tr>
                        <td><span style="font-family: 'JetBrains Mono', monospace; font-weight: 600;">{{ $stud->student_id }}</span></td>
                        <td>
                            <div style="font-weight: 600;">{{ $stud->name }}</div>
                            <div style="font-size: 11px; color: var(--text-muted);">{{ $stud->email }}</div>
                        </td>
                        <td><span class="badge badge-primary">{{ $stud->department?->code ?? 'N/A' }}</span></td>
                        <td>{{ $stud->year_level ? $stud->year_level . ' Year' : 'N/A' }}</td>
                        <td><strong>{{ $stud->enrolledSubjects->count() }}</strong> subjects</td>
                        <td>
                            <span class="badge {{ $stud->is_active ? 'badge-success' : 'badge-danger' }}">
                                {{ $stud->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted" style="padding: 32px;">No students found matching your criteria.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($students->hasPages())
        <div style="padding: 12px 20px; border-top: 1px solid var(--border);">
            {{ $students->links() }}
        </div>
        @endif
    </div>

</div>
@endsection
