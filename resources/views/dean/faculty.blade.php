@extends('layouts.app')

@section('title', 'Faculty & Teaching Loads — ' . ($college ? $college->code : 'College'))
@section('page-title', 'Faculty & Teaching Loads')
@section('page-subtitle', ($college ? $college->name : 'College') . ' — Academic Faculty Roster')

@section('content')
<div class="content-container">

    {{-- Filter Bar --}}
    <div class="card mb-4">
        <div style="padding: 16px 20px;">
            <form method="GET" action="{{ route('dean.faculty') }}" class="flex items-center gap-3" style="flex-wrap: wrap;">
                <div style="flex: 1; min-width: 200px;">
                    <input type="text" name="search" class="form-control" placeholder="Search instructor by name or email..." value="{{ request('search') }}">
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
                    <a href="{{ route('dean.faculty') }}" class="btn btn-outline">Clear</a>
                @endif
            </form>
        </div>
    </div>

    {{-- Faculty List --}}
    <div class="card">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Faculty Member</th>
                        <th>Employee ID</th>
                        <th>Department</th>
                        <th>Status</th>
                        <th>Teaching Loads (Active Subjects)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($instructors as $inst)
                    <tr>
                        <td>
                            <div class="flex items-center gap-3">
                                <div class="sidebar-avatar" style="width: 34px; height: 34px; font-size: 13px;">{{ strtoupper(substr($inst->name, 0, 1)) }}</div>
                                <div>
                                    <div style="font-weight: 600;">{{ $inst->name }}</div>
                                    <div style="font-size: 12px; color: var(--text-muted);">{{ $inst->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span style="font-family: 'JetBrains Mono', monospace; font-size: 12px;">{{ $inst->employee_id ?? 'N/A' }}</span>
                        </td>
                        <td>
                            <span class="badge badge-primary">{{ $inst->department?->code ?? 'Unassigned' }}</span>
                        </td>
                        <td>
                            <span class="badge {{ $inst->is_active ? 'badge-success' : 'badge-danger' }}">
                                {{ $inst->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>
                            @php $loads = $inst->taughtSubjects; @endphp
                            @if($loads->isNotEmpty())
                                <div class="flex gap-2" style="flex-wrap: wrap;">
                                    @foreach($loads as $subj)
                                        <span class="badge badge-gray" title="{{ $subj->name }} ({{ $subj->units }} units)">
                                            {{ $subj->code }}
                                        </span>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-muted" style="font-size: 12px; font-style: italic;">No subjects assigned currently</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted" style="padding: 32px;">No faculty members found matching your criteria.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($instructors->hasPages())
        <div style="padding: 12px 20px; border-top: 1px solid var(--border);">
            {{ $instructors->links() }}
        </div>
        @endif
    </div>

</div>
@endsection
