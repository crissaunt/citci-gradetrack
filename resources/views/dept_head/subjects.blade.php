@extends('layouts.app')

@section('title', 'Department Subjects — ' . ($department ? $department->code : 'Department'))
@section('page-title', 'Manage Department Subjects')
@section('page-subtitle', ($department ? $department->name : 'Department') . ' — Course Catalog & Subject Approval')

@section('content')
<div class="content-container">

    @if(session('success'))
        <div class="alert alert-success mb-4"><i class="fas fa-check-circle" style="margin-right:8px;"></i>{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger mb-4"><i class="fas fa-exclamation-circle" style="margin-right:8px;"></i>{{ session('error') }}</div>
    @endif

    {{-- Status Alert Banners --}}
    @if($returnedCount > 0)
        <div class="alert" style="background:rgba(8,145,178,0.1);border:1px solid rgba(8,145,178,0.3);color:#0891b2;border-radius:10px;padding:12px 16px;margin-bottom:16px;display:flex;align-items:center;gap:10px;">
            <i class="fas fa-undo" style="font-size:16px;"></i>
            <div>
                <strong>{{ $returnedCount }} subject{{ $returnedCount > 1 ? 's' : '' }} returned for revision.</strong>
                Edit and resubmit to send back to the Dean for approval.
                <a href="{{ route('dept-head.subjects.index', ['status' => 'returned_for_revision']) }}" style="color:#0891b2;font-weight:700;text-decoration:underline;margin-left:6px;">View them →</a>
            </div>
        </div>
    @endif

    @if($pendingCount > 0)
        <div class="alert" style="background:rgba(245,158,11,0.1);border:1px solid rgba(245,158,11,0.3);color:#d97706;border-radius:10px;padding:12px 16px;margin-bottom:16px;display:flex;align-items:center;gap:10px;">
            <i class="fas fa-hourglass-half" style="font-size:16px;"></i>
            <div>
                <strong>{{ $pendingCount }} subject{{ $pendingCount > 1 ? 's' : '' }} awaiting Dean approval.</strong>
                You will be notified when the Dean reviews them.
            </div>
        </div>
    @endif

    {{-- Action & Filter Bar --}}
    <div class="card mb-4">
        <div style="padding: 16px 20px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px;">
            <form method="GET" action="{{ route('dept-head.subjects.index') }}" class="flex items-center gap-3" style="flex: 1; min-width: 250px; flex-wrap:wrap;">
                <input type="text" name="search" class="form-control" placeholder="Search subject code or title..." value="{{ request('search') }}" style="flex:1; min-width:160px;">
                <select name="semester_id" class="form-control" style="width: 180px;" onchange="this.form.submit()">
                    <option value="">All Semesters</option>
                    @foreach($semesters as $sem)
                        <option value="{{ $sem->id }}" {{ request('semester_id') == $sem->id ? 'selected' : '' }}>{{ $sem->name }}</option>
                    @endforeach
                </select>
                <select name="status" class="form-control" style="width:180px;" onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    <option value="approved"              {{ request('status') === 'approved'              ? 'selected' : '' }}>✅ Approved</option>
                    <option value="pending_approval"      {{ request('status') === 'pending_approval'      ? 'selected' : '' }}>⏳ Pending Approval</option>
                    <option value="returned_for_revision" {{ request('status') === 'returned_for_revision' ? 'selected' : '' }}>🔄 Returned for Revision</option>
                    <option value="rejected"              {{ request('status') === 'rejected'              ? 'selected' : '' }}>❌ Rejected</option>
                </select>
                <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i></button>
                @if(request()->hasAny(['search', 'semester_id', 'status']))
                    <a href="{{ route('dept-head.subjects.index') }}" class="btn btn-outline">Clear</a>
                @endif
            </form>
            <button onclick="document.getElementById('create-subject-modal').style.display='flex'" class="btn btn-primary">
                <i class="fas fa-plus"></i> Propose New Subject
            </button>
        </div>
    </div>

    {{-- Subjects Table --}}
    <div class="card">
        <div style="padding:20px 24px 16px; border-bottom:1px solid var(--border); display:flex; align-items:center; gap:12px;">
            <span style="font-size:16px;font-weight:700;">Department Subjects</span>
            <span class="badge badge-info">{{ $subjects->total() }} subjects</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Subject Title</th>
                        <th>Units</th>
                        <th>Assigned Instructor</th>
                        <th>Semester</th>
                        <th>Approval Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subjects as $subj)
                    <tr>
                        <td>
                            <span class="badge badge-primary" style="font-family:'JetBrains Mono',monospace;">{{ $subj->code }}</span>
                        </td>
                        <td>
                            <div style="font-weight:600;">{{ $subj->name }}</div>
                            @if($subj->description)
                                <div style="font-size:12px;color:var(--text-muted);">{{ Str::limit($subj->description, 50) }}</div>
                            @endif
                            {{-- Show rejection/revision reason if returned or rejected --}}
                            @if($subj->isReturned() && $subj->rejection_reason)
                                <div style="margin-top:6px; padding:8px 10px; background:rgba(8,145,178,0.08); border:1px solid rgba(8,145,178,0.2); border-radius:6px; font-size:11.5px; color:#0891b2;">
                                    <strong><i class="fas fa-comment-alt" style="margin-right:4px;"></i>Dean's Note:</strong> {{ $subj->rejection_reason }}
                                </div>
                            @elseif($subj->isRejected() && $subj->rejection_reason)
                                <div style="margin-top:6px; padding:8px 10px; background:rgba(239,68,68,0.08); border:1px solid rgba(239,68,68,0.2); border-radius:6px; font-size:11.5px; color:#ef4444;">
                                    <strong><i class="fas fa-ban" style="margin-right:4px;"></i>Rejected:</strong> {{ $subj->rejection_reason }}
                                </div>
                            @endif
                        </td>
                        <td style="font-weight:600; text-align:center;">{{ number_format($subj->units, 1) }}</td>
                        <td>
                            @if($subj->instructor)
                                <div style="font-weight:500;">{{ $subj->instructor->name }}</div>
                                <div style="font-size:11px;color:var(--text-muted);">{{ $subj->instructor->email }}</div>
                            @else
                                <span class="badge badge-warning">Unassigned</span>
                            @endif
                        </td>
                        <td style="font-size:12.5px;color:var(--text-muted);">{{ $subj->semester?->name ?? 'Current' }}</td>
                        <td>
                            <span class="badge {{ $subj->status_badge_class }}">
                                @if($subj->isApproved()) <i class="fas fa-check-circle" style="margin-right:4px;"></i>
                                @elseif($subj->isPending()) <i class="fas fa-hourglass-half" style="margin-right:4px;"></i>
                                @elseif($subj->isReturned()) <i class="fas fa-undo" style="margin-right:4px;"></i>
                                @elseif($subj->isRejected()) <i class="fas fa-ban" style="margin-right:4px;"></i>
                                @endif
                                {{ $subj->status_label }}
                            </span>
                        </td>
                        <td>
                            <div class="action-btn-group">
                                @if($subj->isReturned())
                                    {{-- Allow editing and resubmission for returned subjects --}}
                                    <button onclick="editSubject({{ json_encode($subj) }}, true)" class="btn btn-sm btn-primary" title="Edit & Resubmit">
                                        <i class="fas fa-paper-plane"></i> Resubmit
                                    </button>
                                @elseif(! $subj->isApproved() && ! $subj->isRejected())
                                    {{-- Can still edit pending/draft subjects --}}
                                    <button onclick="editSubject({{ json_encode($subj) }}, false)" class="btn btn-sm btn-outline" title="Edit">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                @elseif($subj->isApproved())
                                    {{-- Approved: only instructor assignment allowed --}}
                                    <button onclick="editSubject({{ json_encode($subj) }}, false)" class="btn btn-sm btn-outline" title="Assign Instructor">
                                        <i class="fas fa-user-tie"></i> Assign
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="text-align:center; padding:48px 20px; color:var(--text-muted);">
                            <i class="fas fa-book-open" style="font-size:32px;margin-bottom:10px;display:block;"></i>
                            No subjects found. Propose a new subject to get started.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($subjects->hasPages())
            <div style="padding:12px 20px; border-top:1px solid var(--border);">{{ $subjects->links() }}</div>
        @endif
    </div>

</div>

{{-- Create Subject Modal --}}
<div id="create-subject-modal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.55); z-index:1000; align-items:center; justify-content:center;">
    <div class="card" style="width:100%; max-width:540px; margin:20px;">
        <div class="card-header flex items-center justify-between">
            <div>
                <h3 style="font-size:16px; font-weight:700;">Propose New Subject</h3>
                <p style="font-size:12px;color:var(--text-muted);margin-top:2px;">Will be submitted for Dean's approval before becoming active.</p>
            </div>
            <button onclick="document.getElementById('create-subject-modal').style.display='none'" style="background:none;border:none;font-size:18px;cursor:pointer;">&times;</button>
        </div>
        <form method="POST" action="{{ route('dept-head.subjects.store') }}" style="padding:20px;">
            @csrf
            <div class="form-group mb-3">
                <label class="form-label">Subject Code <span style="color:#ef4444;">*</span></label>
                <input type="text" name="code" class="form-control" placeholder="e.g. IT301" required>
            </div>
            <div class="form-group mb-3">
                <label class="form-label">Subject Title <span style="color:#ef4444;">*</span></label>
                <input type="text" name="name" class="form-control" placeholder="e.g. Web Systems and Technologies" required>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;" class="mb-3">
                <div class="form-group">
                    <label class="form-label">Units <span style="color:#ef4444;">*</span></label>
                    <input type="number" name="units" class="form-control" value="3" min="1" max="10" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Semester <span style="color:#ef4444;">*</span></label>
                    <select name="semester_id" class="form-control" required>
                        @foreach($semesters as $sem)
                            <option value="{{ $sem->id }}">{{ $sem->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-group mb-3">
                <label class="form-label">Assign Instructor <span style="color:var(--text-muted);font-weight:400;">(optional)</span></label>
                <select name="instructor_id" class="form-control">
                    <option value="">-- Leave Unassigned for now --</option>
                    @foreach($instructors as $inst)
                        <option value="{{ $inst->id }}">{{ $inst->name }} ({{ $inst->employee_id ?? 'Instructor' }})</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group mb-4">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="2" placeholder="Course overview, pre-requisites, topics covered..."></textarea>
            </div>
            <div style="padding:10px 14px; background:rgba(245,158,11,0.08); border:1px solid rgba(245,158,11,0.25); border-radius:8px; margin-bottom:16px; font-size:12px;color:#d97706;">
                <i class="fas fa-info-circle" style="margin-right:6px;"></i>
                This subject will be submitted as <strong>Pending Approval</strong>. The Dean will be notified to review it.
            </div>
            <div style="display:flex;justify-content:flex-end;gap:10px;">
                <button type="button" onclick="document.getElementById('create-subject-modal').style.display='none'" class="btn btn-outline">Cancel</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane" style="margin-right:6px;"></i> Submit for Approval</button>
            </div>
        </form>
    </div>
</div>

{{-- Edit / Resubmit Subject Modal --}}
<div id="edit-subject-modal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.55); z-index:1000; align-items:center; justify-content:center;">
    <div class="card" style="width:100%; max-width:540px; margin:20px;">
        <div class="card-header flex items-center justify-between">
            <div>
                <h3 id="edit-modal-title" style="font-size:16px; font-weight:700;">Edit Subject</h3>
                <p id="edit-modal-subtitle" style="font-size:12px;color:var(--text-muted);margin-top:2px;"></p>
            </div>
            <button onclick="document.getElementById('edit-subject-modal').style.display='none'" style="background:none;border:none;font-size:18px;cursor:pointer;">&times;</button>
        </div>
        <form id="edit-subject-form" method="POST" action="" style="padding:20px;">
            @csrf
            @method('PUT')
            <div class="form-group mb-3">
                <label class="form-label">Subject Code</label>
                <input type="text" id="edit-code" class="form-control" disabled style="background:var(--muted);">
            </div>
            <div class="form-group mb-3">
                <label class="form-label">Subject Title <span style="color:#ef4444;">*</span></label>
                <input type="text" name="name" id="edit-name" class="form-control" required>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;" class="mb-3">
                <div class="form-group">
                    <label class="form-label">Units <span style="color:#ef4444;">*</span></label>
                    <input type="number" name="units" id="edit-units" class="form-control" min="1" max="10" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Semester <span style="color:#ef4444;">*</span></label>
                    <select name="semester_id" id="edit-semester-id" class="form-control" required>
                        @foreach($semesters as $sem)
                            <option value="{{ $sem->id }}">{{ $sem->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-group mb-3">
                <label class="form-label">Assign Instructor</label>
                <select name="instructor_id" id="edit-instructor-id" class="form-control">
                    <option value="">-- Unassigned --</option>
                    @foreach($instructors as $inst)
                        <option value="{{ $inst->id }}">{{ $inst->name }} ({{ $inst->employee_id ?? 'Instructor' }})</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group mb-4">
                <label class="form-label">Description</label>
                <textarea name="description" id="edit-description" class="form-control" rows="2"></textarea>
            </div>
            <div id="resubmit-notice" style="display:none; padding:10px 14px; background:rgba(8,145,178,0.08); border:1px solid rgba(8,145,178,0.25); border-radius:8px; margin-bottom:16px; font-size:12px;color:#0891b2;">
                <i class="fas fa-paper-plane" style="margin-right:6px;"></i>
                Saving will <strong>resubmit</strong> this subject to the Dean for approval.
            </div>
            <div style="display:flex;justify-content:flex-end;gap:10px;">
                <button type="button" onclick="document.getElementById('edit-subject-modal').style.display='none'" class="btn btn-outline">Cancel</button>
                <button type="submit" id="edit-submit-btn" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function editSubject(subj, isResubmit) {
    document.getElementById('edit-code').value    = subj.code;
    document.getElementById('edit-name').value    = subj.name;
    document.getElementById('edit-units').value   = subj.units;
    document.getElementById('edit-semester-id').value  = subj.semester_id;
    document.getElementById('edit-instructor-id').value = subj.instructor_id || '';
    document.getElementById('edit-description').value   = subj.description || '';

    const notice  = document.getElementById('resubmit-notice');
    const title   = document.getElementById('edit-modal-title');
    const subtitle = document.getElementById('edit-modal-subtitle');
    const submitBtn = document.getElementById('edit-submit-btn');

    if (isResubmit) {
        title.textContent   = 'Edit & Resubmit Subject';
        subtitle.textContent = 'Address the Dean\'s feedback and resubmit for approval.';
        notice.style.display = 'block';
        submitBtn.innerHTML  = '<i class="fas fa-paper-plane" style="margin-right:6px;"></i> Resubmit for Approval';
    } else {
        title.textContent   = 'Edit Subject & Assign Instructor';
        subtitle.textContent = '';
        notice.style.display = 'none';
        submitBtn.innerHTML  = 'Save Changes';
    }

    document.getElementById('edit-subject-form').action = `/dept-head/subjects/${subj.id}`;
    document.getElementById('edit-subject-modal').style.display = 'flex';
}
</script>
@endpush
@endsection
