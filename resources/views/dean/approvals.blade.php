@extends('layouts.app')

@section('title', 'Subject Approvals — ' . ($college ? $college->code : 'College'))
@section('page-title', 'Subject Approval Requests')
@section('page-subtitle', ($college ? $college->name : 'College') . ' — Review pending subject proposals from Department Heads')

@section('content')
<div class="content-container">

    @if(session('success'))
        <div class="alert alert-success mb-4"><i class="fas fa-check-circle" style="margin-right:8px;"></i>{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger mb-4"><i class="fas fa-exclamation-circle" style="margin-right:8px;"></i>{{ session('error') }}</div>
    @endif

    {{-- Approval Status Card --}}
    <div class="card mb-4" style="border-left: 4px solid #f59e0b; background: linear-gradient(135deg, rgba(245,158,11,0.08), rgba(245,158,11,0.02));">
        <div style="padding: 18px 24px; display:flex; align-items:center; gap: 16px;">
            <div style="width:48px; height:48px; border-radius:12px; background:rgba(245,158,11,0.15); display:flex; align-items:center; justify-content:center;">
                <i class="fas fa-hourglass-half" style="color:#f59e0b; font-size:20px;"></i>
            </div>
            <div>
                <div style="font-size:28px; font-weight:800; color:#f59e0b; line-height:1;">{{ $pendingCount }}</div>
                <div style="font-size:13px; color:var(--text-muted); margin-top:2px;">Pending Subject{{ $pendingCount !== 1 ? 's' : '' }} awaiting your review</div>
            </div>
            <div style="margin-left:auto;">
                <a href="{{ route('dean.subjects') }}" class="btn btn-outline btn-sm">
                    <i class="fas fa-book"></i> All Subjects
                </a>
            </div>
        </div>
    </div>

    {{-- Approval Workflow Legend --}}
    <div class="card mb-4">
        <div style="padding: 14px 20px; display:flex; gap: 20px; flex-wrap:wrap; align-items:center;">
            <span style="font-size:12px; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:.05em;">Actions:</span>
            <span style="display:flex; align-items:center; gap:6px; font-size:12.5px;">
                <span style="width:10px;height:10px;border-radius:50%;background:#22c55e;display:inline-block;"></span>
                <strong>Approve</strong> — Subject becomes active and assignable
            </span>
            <span style="display:flex; align-items:center; gap:6px; font-size:12.5px;">
                <span style="width:10px;height:10px;border-radius:50%;background:#0891b2;display:inline-block;"></span>
                <strong>Return for Revision</strong> — Department Head corrects and resubmits
            </span>
            <span style="display:flex; align-items:center; gap:6px; font-size:12.5px;">
                <span style="width:10px;height:10px;border-radius:50%;background:#ef4444;display:inline-block;"></span>
                <strong>Reject</strong> — Subject is permanently rejected
            </span>
        </div>
    </div>

    {{-- Pending Subjects Table --}}
    <div class="card">
        <div style="padding: 20px 24px 16px; border-bottom: 1px solid var(--border); display:flex; align-items:center; gap:12px;">
            <span style="font-size:16px; font-weight:700;">Pending Approval Requests</span>
            @if($pendingCount > 0)
                <span class="badge badge-warning">{{ $pendingCount }} pending</span>
            @endif
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Subject</th>
                        <th>Department</th>
                        <th>Units</th>
                        <th>Semester</th>
                        <th>Proposed by</th>
                        <th>Proposed on</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pending as $subject)
                    <tr>
                        <td>
                            <div style="font-weight:700; font-size:13.5px; font-family:'JetBrains Mono',monospace;">{{ $subject->code }}</div>
                            <div style="font-size:12px; color:var(--text-muted); margin-top:2px;">{{ $subject->name }}</div>
                            @if($subject->description)
                                <div style="font-size:11px; color:var(--text-dim); margin-top:3px; max-width:250px; line-height:1.4;">{{ Str::limit($subject->description, 80) }}</div>
                            @endif
                        </td>
                        <td>
                            <span class="badge badge-info">{{ $subject->department?->code }}</span>
                            <div style="font-size:11px; color:var(--text-muted); margin-top:3px;">{{ $subject->department?->name }}</div>
                        </td>
                        <td style="font-weight:600; text-align:center;">{{ number_format($subject->units, 1) }}</td>
                        <td style="font-size:12.5px; color:var(--text-muted);">{{ $subject->semester?->name ?? '—' }}</td>
                        <td>
                            <div style="display:flex; align-items:center; gap:8px;">
                                <div style="width:28px;height:28px;border-radius:50%;background:rgba(217,119,6,0.15);display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;color:#d97706;">
                                    {{ strtoupper(substr($subject->creator?->name ?? 'DH', 0, 2)) }}
                                </div>
                                <div>
                                    <div style="font-size:13px;font-weight:600;">{{ $subject->creator?->name ?? 'Department Head' }}</div>
                                    <div style="font-size:11px;color:var(--text-muted);">Dept. Head</div>
                                </div>
                            </div>
                        </td>
                        <td style="font-size:12px;color:var(--text-muted);">{{ $subject->created_at->format('M d, Y') }}</td>
                        <td>
                            <div class="action-btn-group" style="justify-content:flex-end;">
                                {{-- Approve --}}
                                <form method="POST" action="{{ route('dean.subjects.approve', $subject) }}" style="display:inline;" onsubmit="return confirm('Approve subject {{ $subject->code }}? It will become active immediately.');">
                                    @csrf
                                    <button type="submit" class="btn btn-sm" style="background:#22c55e;color:white;border:none;padding:5px 12px;border-radius:6px;cursor:pointer;font-size:12px;font-weight:600;">
                                        <i class="fas fa-check"></i> Approve
                                    </button>
                                </form>

                                {{-- Return for Revision --}}
                                <button type="button" class="btn btn-sm btn-outline" style="border-color:#0891b2;color:#0891b2;padding:5px 12px;"
                                        onclick="openReturnModal({{ $subject->id }}, '{{ addslashes($subject->code) }} - {{ addslashes($subject->name) }}')">
                                    <i class="fas fa-undo"></i> Return
                                </button>

                                {{-- Reject --}}
                                <button type="button" class="btn btn-sm btn-outline" style="border-color:#ef4444;color:#ef4444;padding:5px 12px;"
                                        onclick="openRejectModal({{ $subject->id }}, '{{ addslashes($subject->code) }} - {{ addslashes($subject->name) }}')">
                                    <i class="fas fa-times"></i> Reject
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="text-align:center; padding: 60px 20px; color: var(--text-muted);">
                            <i class="fas fa-check-double" style="font-size:36px; color:#22c55e; margin-bottom:12px; display:block;"></i>
                            <div style="font-size:16px; font-weight:600; margin-bottom:6px;">All caught up!</div>
                            <div style="font-size:13px;">No pending subject approval requests in your college.</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($pending->hasPages())
            <div style="padding:16px 20px; border-top:1px solid var(--border);">{{ $pending->links() }}</div>
        @endif
    </div>

</div>

{{-- Return for Revision Modal --}}
<div id="return-modal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.55); z-index:9999; align-items:center; justify-content:center;">
    <div style="background:var(--card-bg); border-radius:16px; padding:32px; width:520px; max-width:95vw; box-shadow:0 20px 60px rgba(0,0,0,0.4);">
        <div style="display:flex; align-items:center; gap:12px; margin-bottom:20px;">
            <div style="width:42px;height:42px;border-radius:10px;background:rgba(8,145,178,0.15);display:flex;align-items:center;justify-content:center;">
                <i class="fas fa-undo" style="color:#0891b2;font-size:18px;"></i>
            </div>
            <div>
                <div style="font-size:16px;font-weight:700;">Return for Revision</div>
                <div id="return-subject-label" style="font-size:12.5px;color:var(--text-muted);margin-top:2px;"></div>
            </div>
        </div>
        <form id="return-form" method="POST">
            @csrf
            <div class="form-group mb-4">
                <label class="form-label">Reason / Revision Notes <span style="color:#ef4444;">*</span></label>
                <textarea name="rejection_reason" class="form-control" rows="4" required
                          placeholder="Explain what needs to be corrected (e.g., subject code conflicts with existing curriculum, incorrect unit count, incomplete description)..."></textarea>
                <div style="font-size:11.5px;color:var(--text-muted);margin-top:6px;">The Department Head will see this message and be notified.</div>
            </div>
            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <button type="button" class="btn btn-outline" onclick="closeModals()">Cancel</button>
                <button type="submit" class="btn btn-primary" style="background:#0891b2;">
                    <i class="fas fa-undo" style="margin-right:6px;"></i> Return for Revision
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Reject Modal --}}
<div id="reject-modal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.55); z-index:9999; align-items:center; justify-content:center;">
    <div style="background:var(--card-bg); border-radius:16px; padding:32px; width:520px; max-width:95vw; box-shadow:0 20px 60px rgba(0,0,0,0.4);">
        <div style="display:flex; align-items:center; gap:12px; margin-bottom:20px;">
            <div style="width:42px;height:42px;border-radius:10px;background:rgba(239,68,68,0.12);display:flex;align-items:center;justify-content:center;">
                <i class="fas fa-ban" style="color:#ef4444;font-size:18px;"></i>
            </div>
            <div>
                <div style="font-size:16px;font-weight:700;">Reject Subject</div>
                <div id="reject-subject-label" style="font-size:12.5px;color:var(--text-muted);margin-top:2px;"></div>
            </div>
        </div>
        <div style="padding:12px 14px; background:rgba(239,68,68,0.08); border:1px solid rgba(239,68,68,0.2); border-radius:8px; margin-bottom:18px; font-size:12.5px; color:#ef4444;">
            <i class="fas fa-exclamation-triangle" style="margin-right:6px;"></i>
            <strong>Warning:</strong> Rejection is permanent. The Department Head cannot resubmit a rejected subject.
        </div>
        <form id="reject-form" method="POST">
            @csrf
            <div class="form-group mb-4">
                <label class="form-label">Reason for Rejection <span style="color:#ef4444;">*</span></label>
                <textarea name="rejection_reason" class="form-control" rows="4" required
                          placeholder="Provide a clear reason for rejection (e.g., this subject is not part of the approved CHED curriculum for this program, duplicate of existing subject IT201)..."></textarea>
                <div style="font-size:11.5px;color:var(--text-muted);margin-top:6px;">The Department Head will be notified with this reason.</div>
            </div>
            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <button type="button" class="btn btn-outline" onclick="closeModals()">Cancel</button>
                <button type="submit" class="btn btn-danger" style="background:#ef4444;color:white;border:none;padding:10px 20px;border-radius:8px;font-weight:600;cursor:pointer;">
                    <i class="fas fa-times" style="margin-right:6px;"></i> Reject Subject
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@section('scripts')
<script>
function openReturnModal(subjectId, subjectLabel) {
    document.getElementById('return-subject-label').textContent = subjectLabel;
    document.getElementById('return-form').action = '/dean/subjects/' + subjectId + '/return';
    document.getElementById('return-modal').style.display = 'flex';
}

function openRejectModal(subjectId, subjectLabel) {
    document.getElementById('reject-subject-label').textContent = subjectLabel;
    document.getElementById('reject-form').action = '/dean/subjects/' + subjectId + '/reject';
    document.getElementById('reject-modal').style.display = 'flex';
}

function closeModals() {
    document.getElementById('return-modal').style.display = 'none';
    document.getElementById('reject-modal').style.display = 'none';
}

// Close modals when clicking backdrop
['return-modal', 'reject-modal'].forEach(id => {
    document.getElementById(id).addEventListener('click', function(e) {
        if (e.target === this) closeModals();
    });
});
</script>
@endsection
