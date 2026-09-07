<?php

namespace App\Http\Controllers\Dean;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Subject;
use App\Models\Department;
use App\Models\College;
use App\Models\AuditLog;
use App\Models\Notification;
use Illuminate\Http\Request;

class AcademicController extends Controller
{
    /**
     * View faculty and teaching loads across the college.
     */
    public function faculty(Request $request)
    {
        $dean = auth()->user();
        $college = $dean->college ?? College::first();
        $departmentIds = $college ? $college->departments()->pluck('id')->toArray() : [];

        $query = User::instructors()
            ->with(['department', 'taughtSubjects.semester'])
            ->whereIn('department_id', $departmentIds);

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(fn($q) => $q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"));
        }

        $instructors = $query->paginate(15);
        $departments = Department::whereIn('id', $departmentIds)->get();

        return view('dean.faculty', compact('college', 'instructors', 'departments'));
    }

    /**
     * View subjects across the college (all approved & active subjects).
     */
    public function subjects(Request $request)
    {
        $dean = auth()->user();
        $college = $dean->college ?? College::first();
        $departmentIds = $college ? $college->departments()->pluck('id')->toArray() : [];

        $query = Subject::with(['department', 'instructor', 'semester', 'creator'])
            ->whereIn('department_id', $departmentIds);

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            // Default: show approved/active subjects
            $query->where('status', Subject::STATUS_APPROVED);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(fn($q) => $q->where('name', 'like', "%{$search}%")->orWhere('code', 'like', "%{$search}%"));
        }

        $subjects    = $query->paginate(15);
        $departments = Department::whereIn('id', $departmentIds)->get();
        $pendingCount = Subject::whereIn('department_id', $departmentIds)->pendingApproval()->count();

        return view('dean.subjects', compact('college', 'subjects', 'departments', 'pendingCount'));
    }

    /**
     * Subject Approval Requests page — list all PENDING subjects in the Dean's college.
     */
    public function approvals(Request $request)
    {
        $dean = auth()->user();
        $college = $dean->college ?? College::first();
        $departmentIds = $college ? $college->departments()->pluck('id')->toArray() : [];

        $pending = Subject::with(['department', 'instructor', 'semester', 'creator'])
            ->whereIn('department_id', $departmentIds)
            ->pendingApproval()
            ->latest()
            ->paginate(15);

        $pendingCount = $pending->total();

        return view('dean.approvals', compact('college', 'pending', 'pendingCount'));
    }

    /**
     * Approve a subject — makes it active.
     */
    public function approveSubject(Request $request, Subject $subject)
    {
        $dean = auth()->user();
        $this->authorizeDeanForSubject($dean, $subject);

        if (! $subject->isPending()) {
            return back()->with('error', 'Only pending subjects can be approved.');
        }

        $subject->update([
            'status'      => Subject::STATUS_APPROVED,
            'is_active'   => true,
            'approved_by' => $dean->id,
            'approved_at' => now(),
            'rejection_reason' => null,
        ]);

        $this->notifyDeptHead($subject, $dean, 'approved');

        AuditLog::log('APPROVE_SUBJECT', 'Subject', $subject->id, null, [
            'dean_id' => $dean->id,
        ]);

        return back()->with('success', "Subject \"{$subject->code} - {$subject->name}\" has been approved and is now active.");
    }

    /**
     * Return a subject to the Department Head for revision.
     */
    public function returnSubject(Request $request, Subject $subject)
    {
        $dean = auth()->user();
        $this->authorizeDeanForSubject($dean, $subject);

        $request->validate([
            'rejection_reason' => ['required', 'string', 'max:1000'],
        ]);

        if (! $subject->isPending()) {
            return back()->with('error', 'Only pending subjects can be returned for revision.');
        }

        $subject->update([
            'status'           => Subject::STATUS_RETURNED,
            'is_active'        => false,
            'rejection_reason' => $request->rejection_reason,
            'approved_by'      => null,
            'approved_at'      => null,
        ]);

        $this->notifyDeptHead($subject, $dean, 'returned');

        AuditLog::log('RETURN_SUBJECT', 'Subject', $subject->id, null, [
            'reason' => $request->rejection_reason,
        ]);

        return back()->with('success', "Subject \"{$subject->code}\" returned to the Department Head for revision.");
    }

    /**
     * Reject a subject permanently.
     */
    public function rejectSubject(Request $request, Subject $subject)
    {
        $dean = auth()->user();
        $this->authorizeDeanForSubject($dean, $subject);

        $request->validate([
            'rejection_reason' => ['required', 'string', 'max:1000'],
        ]);

        if (! $subject->isPending()) {
            return back()->with('error', 'Only pending subjects can be rejected.');
        }

        $subject->update([
            'status'           => Subject::STATUS_REJECTED,
            'is_active'        => false,
            'rejection_reason' => $request->rejection_reason,
            'approved_by'      => null,
            'approved_at'      => null,
        ]);

        $this->notifyDeptHead($subject, $dean, 'rejected');

        AuditLog::log('REJECT_SUBJECT', 'Subject', $subject->id, null, [
            'reason' => $request->rejection_reason,
        ]);

        return back()->with('success', "Subject \"{$subject->code}\" has been rejected.");
    }

    /**
     * View students enrolled across the college.
     */
    public function students(Request $request)
    {
        $dean = auth()->user();
        $college = $dean->college ?? College::first();
        $departmentIds = $college ? $college->departments()->pluck('id')->toArray() : [];

        $query = User::students()
            ->with(['department', 'enrolledSubjects'])
            ->whereIn('department_id', $departmentIds);

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        if ($request->filled('year_level')) {
            $query->where('year_level', $request->year_level);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(fn($q) => $q->where('name', 'like', "%{$search}%")->orWhere('student_id', 'like', "%{$search}%"));
        }

        $students    = $query->paginate(20);
        $departments = Department::whereIn('id', $departmentIds)->get();

        return view('dean.students', compact('college', 'students', 'departments'));
    }

    // ── Private Helpers ───────────────────────────────────────────────────────

    /**
     * Ensure the Dean owns the college that the subject's department belongs to.
     */
    private function authorizeDeanForSubject(User $dean, Subject $subject): void
    {
        $college = $dean->college ?? College::first();
        $collegeDepIds = $college ? $college->departments()->pluck('id')->toArray() : [];

        if (! in_array($subject->department_id, $collegeDepIds)) {
            abort(403, 'You are not authorized to review this subject.');
        }
    }

    /**
     * Notify the Department Head who originally created the subject.
     */
    private function notifyDeptHead(Subject $subject, User $dean, string $action): void
    {
        $recipientId = $subject->created_by;
        if (! $recipientId) {
            // Fallback: notify the department head assigned to the department
            $deptHead = User::where('role', 'department_head')
                ->where('department_id', $subject->department_id)
                ->first();
            $recipientId = $deptHead?->id;
        }

        if (! $recipientId) {
            return;
        }

        $message = match($action) {
            'approved' => "✅ Dean {$dean->name} has approved your subject \"{$subject->code} - {$subject->name}\". It is now active.",
            'returned' => "🔄 Dean {$dean->name} has returned \"{$subject->code} - {$subject->name}\" for revision: {$subject->rejection_reason}",
            'rejected' => "❌ Dean {$dean->name} has rejected your subject \"{$subject->code} - {$subject->name}\": {$subject->rejection_reason}",
        };

        $notifType = match($action) {
            'approved' => 'success',
            'returned' => 'info',
            'rejected' => 'danger',
        };

        $notifTitle = match($action) {
            'approved' => 'Subject Approved',
            'returned' => 'Subject Returned for Revision',
            'rejected' => 'Subject Rejected',
        };

        Notification::create([
            'user_id' => $recipientId,
            'title'   => $notifTitle,
            'message' => $message,
            'type'    => $notifType,
            'link'    => route('dept-head.subjects.index'),
        ]);
    }
}
