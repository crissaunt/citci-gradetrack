@extends('layouts.app')

@section('title', 'Create User')
@section('page-title', 'Create User')

@section('content')

{{-- ── Page Header ─────────────────────────────────────────── --}}
<div class="page-header" style="margin-bottom:24px;">
    <div class="page-header-left">
        <div class="breadcrumb">
            <a href="{{ route('admin.users.index') }}">Users</a>
            <i class="fas fa-chevron-right" style="font-size:9px;"></i>
            <span>Create</span>
        </div>
        <h1 style="margin-top:6px;">Add New User</h1>
        <p style="color:var(--text-muted);font-size:13.5px;margin-top:3px;">Create an administrator, instructor, or student account</p>
    </div>
    <a href="{{ route('admin.users.index') }}" class="btn btn-outline">
        <i class="fas fa-arrow-left"></i> Back to Users
    </a>
</div>

{{-- ── Form Card ───────────────────────────────────────────── --}}
<div style="max-width:700px;">
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title"><i class="fas fa-user-plus" style="color:var(--accent);margin-right:8px;"></i>User Details</div>
                <div class="card-subtitle">Fill in all required fields to create the account</div>
            </div>
        </div>

        <form action="{{ route('admin.users.store') }}" method="POST" style="padding:24px;">
            @csrf

            {{-- Name + Email --}}
            <div class="form-row form-row-2">
                <div class="form-group">
                    <label class="form-label" for="name">Full Name <span style="color:var(--danger);">*</span></label>
                    <input id="name" type="text" name="name" class="form-control"
                           value="{{ old('name') }}" required placeholder="e.g. Juan Dela Cruz">
                    @error('name')<div class="form-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label" for="email">Email Address <span style="color:var(--danger);">*</span></label>
                    <input id="email" type="email" name="email" class="form-control"
                           value="{{ old('email') }}" required placeholder="email@citci.edu.ph">
                    @error('email')<div class="form-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                </div>
            </div>

            {{-- Password --}}
            <div class="form-row form-row-2">
                <div class="form-group">
                    <label class="form-label" for="password">Password <span style="color:var(--danger);">*</span></label>
                    <input id="password" type="password" name="password" class="form-control"
                           required placeholder="Minimum 8 characters">
                    @error('password')<div class="form-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label" for="password_confirmation">Confirm Password <span style="color:var(--danger);">*</span></label>
                    <input id="password_confirmation" type="password" name="password_confirmation"
                           class="form-control" required placeholder="Repeat password">
                </div>
            </div>

            {{-- Role + College + Department --}}
            <div class="form-row form-row-3">
                <div class="form-group">
                    <label class="form-label" for="role">Role <span style="color:var(--danger);">*</span></label>
                    <select id="role" name="role" class="form-control" required onchange="toggleRoleFields(this.value)">
                        <option value="">Select role…</option>
                        <option value="system_admin"     {{ old('role') === 'system_admin'     ? 'selected' : '' }}>System Administrator</option>
                        <option value="dean"             {{ old('role') === 'dean'             ? 'selected' : '' }}>Dean (College Head)</option>
                        <option value="department_head"  {{ old('role') === 'department_head'  ? 'selected' : '' }}>Department Head / Chair</option>
                        <option value="instructor"       {{ old('role') === 'instructor'       ? 'selected' : '' }}>Instructor</option>
                        <option value="student"          {{ old('role') === 'student'          ? 'selected' : '' }}>Student</option>
                    </select>
                    @error('role')<div class="form-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label" for="college_id">College Unit</label>
                    <select id="college_id" name="college_id" class="form-control">
                        <option value="">Select College…</option>
                        @foreach($colleges as $col)
                        <option value="{{ $col->id }}" {{ old('college_id') == $col->id ? 'selected' : '' }}>{{ $col->code }} — {{ $col->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label" for="department_id">Department / Program</label>
                    <select id="department_id" name="department_id" class="form-control">
                        <option value="">Select Department…</option>
                        @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->code }} — {{ $dept->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Student-specific fields --}}
            <div id="student-fields" class="form-row form-row-2" style="{{ old('role') !== 'student' ? 'display:none;' : '' }}">
                <div class="form-group">
                    <label class="form-label" for="student_id">Student ID Number</label>
                    <input id="student_id" name="student_id" type="text" class="form-control"
                           value="{{ old('student_id') }}" placeholder="e.g. 2025-00001"
                           style="font-family:'JetBrains Mono',monospace;">
                    @error('student_id')<div class="form-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label" for="year_level">Year Level</label>
                    <select id="year_level" name="year_level" class="form-control">
                        <option value="">Select…</option>
                        @foreach(['1st', '2nd', '3rd', '4th'] as $yr)
                        <option value="{{ $yr }}" {{ old('year_level') === $yr ? 'selected' : '' }}>{{ $yr }} Year</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Employee / Faculty-specific fields --}}
            <div id="instructor-fields" class="form-row form-row-2" style="{{ in_array(old('role'), ['dean', 'department_head', 'instructor']) ? '' : 'display:none;' }}">
                <div class="form-group">
                    <label class="form-label" for="employee_id">Employee ID</label>
                    <input id="employee_id" name="employee_id" type="text" class="form-control"
                           value="{{ old('employee_id') }}" placeholder="e.g. EMP-001"
                           style="font-family:'JetBrains Mono',monospace;">
                    @error('employee_id')<div class="form-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label" for="phone">Phone Number</label>
                    <input id="phone" name="phone" type="text" class="form-control"
                           value="{{ old('phone') }}" placeholder="+63 9XX XXX XXXX">
                </div>
            </div>

            {{-- Actions --}}
            <div style="display:flex;gap:12px;padding-top:8px;border-top:1px solid var(--border);margin-top:8px;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-user-plus"></i> Create User
                </button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
function toggleRoleFields(role) {
    document.getElementById('student-fields').style.display    = (role === 'student') ? 'grid' : 'none';
    document.getElementById('instructor-fields').style.display = (role === 'instructor' || role === 'dean' || role === 'department_head') ? 'grid' : 'none';
}
</script>
@endpush
