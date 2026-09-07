@extends('layouts.app')

@section('title', 'Department Students — ' . ($department ? $department->code : 'Department'))
@section('page-title', 'Department Enrolled Students')
@section('page-subtitle', ($department ? $department->name : 'Department') . ' — Student Roster')

@section('content')
<div class="content-container">

    {{-- Filter Bar --}}
    <div class="card mb-4">
        <div style="padding: 16px 20px;">
            <form method="GET" action="{{ route('dept-head.students') }}" class="flex items-center gap-3" style="flex-wrap: wrap;">
                <div style="flex: 1; min-width: 200px;">
                    <input type="text" name="search" class="form-control" placeholder="Search student name or ID..." value="{{ request('search') }}">
                </div>
                <div style="width: 150px;">
                    <select name="year_level" class="form-control" onchange="this.form.submit()">
                        <option value="">All Year Levels</option>
                        @foreach(['1st', '2nd', '3rd', '4th'] as $yr)
                            <option value="{{ $yr }}" {{ request('year_level') == $yr ? 'selected' : '' }}>{{ $yr }} Year</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Filter</button>
                @if(request()->hasAny(['search', 'year_level']))
                    <a href="{{ route('dept-head.students') }}" class="btn btn-outline">Clear</a>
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
                        <th>Year Level</th>
                        <th>Enrolled Courses</th>
                        <th>Account Status</th>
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
                        <td colspan="5" class="text-center text-muted" style="padding: 32px;">No students found in this department.</td>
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
