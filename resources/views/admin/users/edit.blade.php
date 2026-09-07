@extends('layouts.app')

@section('title', 'Edit — ' . $user->name)
@section('page-title', 'Edit User')

@section('content')

{{-- ── Page Header ─────────────────────────────────────────── --}}
<div class="page-header" style="margin-bottom:24px;">
    <div class="page-header-left">
        <div class="breadcrumb">
            <a href="{{ route('admin.users.index') }}">Users</a>
            <i class="fas fa-chevron-right" style="font-size:9px;"></i>
            <span>Edit</span>
        </div>
        <h1 style="margin-top:6px;">Edit User</h1>
        <p style="color:var(--text-muted);font-size:13.5px;margin-top:3px;">Modifying account for <strong>{{ $user->name }}</strong></p>
    </div>
    <a href="{{ route('admin.users.index') }}" class="btn btn-outline">
        <i class="fas fa-arrow-left"></i> Back to Users
    </a>
</div>

<div style="max-width:700px;">
    {{-- ── User Summary Strip ──────────────────────────────── --}}
    <div style="display:flex;align-items:center;gap:14px;padding:16px 20px;background:var(--muted);border-radius:var(--radius);margin-bottom:16px;">
        <div style="width:46px;height:46px;border-radius:50%;background:var(--gradient-accent);display:flex;align-items:center;justify-content:center;font-size:18px;font-weight:800;color:#fff;flex-shrink:0;">
            {{ strtoupper(substr($user->name, 0, 1)) }}
        </div>
        <div>
            <div style="font-weight:700;font-size:15px;color:var(--text);">{{ $user->name }}</div>
            <div style="font-size:12.5px;color:var(--text-muted);">{{ $user->email }} · <span class="badge {{ $user->role === 'admin' ? 'badge-primary' : ($user->role === 'instructor' ? 'badge-info' : 'badge-success') }}" style="font-size:10px;">{{ ucfirst($user->role) }}</span></div>
        </div>
        <span class="badge {{ $user->is_active ? 'badge-success' : 'badge-danger' }}" style="margin-left:auto;">
            {{ $user->is_active ? 'Active' : 'Inactive' }}
        </span>
    </div>

    {{-- ── Edit Form Card ──────────────────────────────────── --}}
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title"><i class="fas fa-user-edit" style="color:var(--accent);margin-right:8px;"></i>Edit Details</div>
                <div class="card-subtitle">Leave password fields blank to keep the current password</div>
            </div>
        </div>

        <form action="{{ route('admin.users.update', $user) }}" method="POST" style="padding:24px;">
            @csrf @method('PUT')

            {{-- Name + Email --}}
            <div class="form-row form-row-2">
                <div class="form-group">
                    <label class="form-label" for="name">Full Name <span style="color:var(--danger);">*</span></label>
                    <input id="name" type="text" name="name" class="form-control"
                           value="{{ old('name', $user->name) }}" required>
                    @error('name')<div class="form-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label" for="email">Email Address <span style="color:var(--danger);">*</span></label>
                    <input id="email" type="email" name="email" class="form-control"
                           value="{{ old('email', $user->email) }}" required>
                    @error('email')<div class="form-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                </div>
            </div>

            {{-- Password --}}
            <div class="form-row form-row-2">
                <div class="form-group">
                    <label class="form-label" for="password">
                        New Password
                        <span style="font-weight:400;text-transform:none;letter-spacing:0;font-size:11px;color:var(--text-muted);">(leave blank to keep)</span>
                    </label>
                    <input id="password" type="password" name="password" class="form-control" placeholder="••••••••">
                    @error('password')<div class="form-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label" for="password_confirmation">Confirm New Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" placeholder="••••••••">
                </div>
            </div>

            {{-- Role + College + Department --}}
            <div class="form-row form-row-3">
                <div class="form-group">
                    <label class="form-label" for="role">Role <span style="color:var(--danger);">*</span></label>
                    <select id="role" name="role" class="form-control" required onchange="toggleRoleFields(this.value)">
                        <option value="system_admin"     {{ old('role', $user->role) === 'system_admin' || old('role', $user->role) === 'admin' ? 'selected' : '' }}>System Administrator</option>
                        <option value="dean"             {{ old('role', $user->role) === 'dean'             ? 'selected' : '' }}>Dean (College Head)</option>
                        <option value="department_head"  {{ old('role', $user->role) === 'department_head'  ? 'selected' : '' }}>Department Head / Chair</option>
                        <option value="instructor"       {{ old('role', $user->role) === 'instructor'       ? 'selected' : '' }}>Instructor</option>
                        <option value="student"          {{ old('role', $user->role) === 'student'          ? 'selected' : '' }}>Student</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label" for="college_id">College Unit</label>
                    <select id="college_id" name="college_id" class="form-control">
                        <option value="">Select College…</option>
                        @foreach($colleges as $col)
                        <option value="{{ $col->id }}" {{ old('college_id', $user->college_id) == $col->id ? 'selected' : '' }}>{{ $col->code }} — {{ $col->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label" for="department_id">Department / Program</label>
                    <select id="department_id" name="department_id" class="form-control">
                        <option value="">Select Department…</option>
                        @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ old('department_id', $user->department_id) == $dept->id ? 'selected' : '' }}>{{ $dept->code }} — {{ $dept->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Student fields --}}
            <div id="student-fields" class="form-row form-row-2" style="{{ ($user->role !== 'student') ? 'display:none;' : '' }}">
                <div class="form-group">
                    <label class="form-label">Student ID Number</label>
                    <input name="student_id" type="text" class="form-control"
                           value="{{ old('student_id', $user->student_id) }}"
                           placeholder="e.g. 2025-00001"
                           style="font-family:'JetBrains Mono',monospace;">
                    @error('student_id')<div class="form-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Year Level</label>
                    <select name="year_level" class="form-control">
                        <option value="">Select…</option>
                        @foreach(['1st', '2nd', '3rd', '4th'] as $yr)
                        <option value="{{ $yr }}" {{ old('year_level', $user->year_level) === $yr ? 'selected' : '' }}>{{ $yr }} Year</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Employee / Faculty fields --}}
            <div id="instructor-fields" class="form-row form-row-2" style="{{ !in_array($user->role, ['dean', 'department_head', 'instructor']) ? 'display:none;' : '' }}">
                <div class="form-group">
                    <label class="form-label">Employee ID</label>
                    <input name="employee_id" type="text" class="form-control"
                           value="{{ old('employee_id', $user->employee_id) }}"
                           placeholder="e.g. EMP-001"
                           style="font-family:'JetBrains Mono',monospace;">
                    @error('employee_id')<div class="form-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Phone Number</label>
                    <input name="phone" type="text" class="form-control"
                           value="{{ old('phone', $user->phone) }}"
                           placeholder="+63 9XX XXX XXXX">
                </div>
            </div>

            {{-- Actions --}}
            <div style="display:flex;gap:12px;padding-top:8px;border-top:1px solid var(--border);margin-top:8px;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Changes</button>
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
