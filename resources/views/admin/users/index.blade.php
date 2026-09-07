@extends('layouts.app')

@section('title', 'User Management')
@section('page-title', 'User Management')
@section('page-subtitle', '— Administrators, Instructors & Students')

@push('styles')
<style>
    .users-filter-bar {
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
    .users-filter-bar .form-control {
        height: 38px;
        font-size: 13px;
        border-radius: var(--radius-sm);
    }
    .user-table-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        overflow: hidden;
    }
    .user-table-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 20px;
        border-bottom: 1px solid var(--border);
    }
    .user-table-title {
        font-size: 14px; font-weight: 700; color: var(--text);
    }
    .user-table-count {
        font-family: 'JetBrains Mono', monospace;
        font-size: 11px;
        color: var(--text-muted);
        background: var(--muted);
        padding: 3px 9px;
        border-radius: 20px;
        margin-left: 8px;
    }
    .user-avatar {
        width: 34px; height: 34px;
        border-radius: 50%;
        background: var(--gradient-accent);
        display: flex; align-items: center; justify-content: center;
        font-size: 13px; font-weight: 700; color: #fff;
        flex-shrink: 0;
    }
    .user-avatar.admin    { background: var(--gradient-accent); }
    .user-avatar.instructor { background: linear-gradient(135deg,#0891b2,#22d3ee); }
    .user-avatar.student  { background: linear-gradient(135deg,#16a34a,#4ade80); }

    .action-btn-group { display: flex; gap: 5px; justify-content: flex-end; }

    /* Pagination custom styling */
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
    .pagination-wrap span.relative { display: flex; gap: 4px; }
    .pagination-wrap a,
    .pagination-wrap span[aria-current] span,
    .pagination-wrap span.relative > span:not([aria-current]) {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 32px; height: 32px;
        border-radius: var(--radius-sm);
        font-size: 13px;
        padding: 0 8px;
        border: 1px solid var(--border);
        background: var(--bg-card);
        color: var(--text-muted);
        text-decoration: none;
        transition: all 0.15s;
    }
    .pagination-wrap a:hover { border-color: var(--accent); color: var(--accent); }
    .pagination-wrap span[aria-current] span {
        background: var(--gradient-accent);
        border-color: var(--accent);
        color: #fff;
        font-weight: 700;
    }
</style>
@endpush

@section('content')

{{-- ── Page Header ─────────────────────────────────────────── --}}
<div class="page-header" style="margin-bottom:20px;">
    <div class="page-header-left">
        <div class="breadcrumb"><span>Admin</span><i class="fas fa-chevron-right" style="font-size:9px;"></i><span>Users</span></div>
        <h1 style="margin-top:6px;">Users</h1>
        <p style="color:var(--text-muted);font-size:13.5px;margin-top:3px;">Manage administrators, instructors, and students</p>
    </div>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
        <i class="fas fa-user-plus"></i> Add User
    </a>
</div>

{{-- ── Filters ─────────────────────────────────────────────── --}}
<form method="GET" action="{{ route('admin.users.index') }}">
    <div class="users-filter-bar">
        <div style="flex:1;min-width:200px;">
            <input type="text" name="search" class="form-control"
                   placeholder="Search by name, email, or ID…"
                   value="{{ request('search') }}">
        </div>
        <select name="role" class="form-control" style="width:180px;">
            <option value="">All Roles</option>
            <option value="system_admin"     {{ request('role') === 'system_admin'     ? 'selected' : '' }}>System Admin</option>
            <option value="dean"             {{ request('role') === 'dean'             ? 'selected' : '' }}>Dean</option>
            <option value="department_head"  {{ request('role') === 'department_head'  ? 'selected' : '' }}>Department Head</option>
            <option value="instructor"       {{ request('role') === 'instructor'       ? 'selected' : '' }}>Instructor</option>
            <option value="student"          {{ request('role') === 'student'          ? 'selected' : '' }}>Student</option>
        </select>
        <button type="submit" class="btn btn-primary" style="height:38px;padding:0 18px;">
            <i class="fas fa-search"></i> Search
        </button>
        @if(request()->hasAny(['search', 'role']))
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline" style="height:38px;padding:0 18px;">
                <i class="fas fa-times"></i> Clear
            </a>
        @endif
    </div>
</form>

{{-- ── Users Table ─────────────────────────────────────────── --}}
<div class="user-table-card">
    <div class="user-table-header">
        <div style="display:flex;align-items:center;">
            <span class="user-table-title">All Users</span>
            <span class="user-table-count">{{ $users->total() }}</span>
        </div>
        <div style="display:flex;gap:8px;align-items:center;">
            <span style="font-size:12px;color:var(--text-muted);">
                Showing {{ $users->firstItem() }}–{{ $users->lastItem() }} of {{ $users->total() }}
            </span>
        </div>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>User</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>ID / Employee #</th>
                    <th>College / Department</th>
                    <th>Status</th>
                    <th style="text-align:right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:11px;">
                            <div class="user-avatar {{ $user->role }}">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                            <div>
                                <div style="font-weight:600;font-size:13.5px;">{{ $user->name }}</div>
                                <div class="text-sm text-muted">{{ $user->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="text-muted" style="font-size:13px;">{{ $user->email }}</td>
                    <td>
                        @php
                            $bClass = match($user->role) {
                                'system_admin', 'admin' => 'badge-primary',
                                'dean'                  => 'badge-warning',
                                'department_head'       => 'badge-info',
                                'instructor'            => 'badge-primary',
                                default                 => 'badge-success',
                            };
                        @endphp
                        <span class="badge {{ $bClass }}">
                            {{ $user->role_display_name }}
                        </span>
                    </td>
                    <td class="text-muted text-sm" style="font-family:'JetBrains Mono',monospace;font-size:12px;">
                        {{ $user->student_id ?? $user->employee_id ?? '—' }}
                    </td>
                    <td class="text-muted text-sm">
                        @if($user->college)
                            <strong>{{ $user->college->code }}</strong>
                        @endif
                        @if($user->department)
                            {{ $user->college ? '·' : '' }} {{ $user->department->code }}
                        @endif
                        @if(!$user->college && !$user->department)
                            —
                        @endif
                    </td>
                    <td>
                        <span class="badge {{ $user->is_active ? 'badge-success' : 'badge-danger' }}">
                            <i class="fas {{ $user->is_active ? 'fa-check-circle' : 'fa-ban' }}" style="font-size:9px;margin-right:4px;"></i>
                            {{ $user->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>
                        <div class="action-btn-group">
                            <a href="{{ route('admin.users.edit', $user) }}"
                               class="btn btn-outline btn-sm" title="Edit user">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.users.toggle-status', $user) }}" method="POST" style="display:inline;">
                                @csrf @method('PATCH')
                                <button type="submit"
                                        class="btn {{ $user->is_active ? 'btn-warning' : 'btn-success' }} btn-sm"
                                        title="{{ $user->is_active ? 'Deactivate' : 'Activate' }}">
                                    <i class="fas {{ $user->is_active ? 'fa-ban' : 'fa-check' }}"></i>
                                </button>
                            </form>
                            @if($user->id !== auth()->id())
                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" style="display:inline;"
                                  onsubmit="return confirm('Delete {{ addslashes($user->name) }}? This cannot be undone.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" title="Delete user">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7">
                        <div class="empty-state">
                            <i class="fas fa-users"></i>
                            No users found matching your search.
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrap">
        <span class="text-sm">Page {{ $users->currentPage() }} of {{ $users->lastPage() }}</span>
        {{ $users->withQueryString()->links() }}
    </div>
</div>

@endsection
