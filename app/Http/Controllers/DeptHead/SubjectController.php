<?php

namespace App\Http\Controllers\DeptHead;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use App\Models\Semester;
use App\Models\User;
use App\Models\Department;
use App\Models\AuditLog;
use App\Models\Notification;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    /**
     * Display department subjects grouped by status.
     */
    public function index(Request $request)
    {
        $deptHead   = auth()->user();
        $department = $deptHead->department ?? Department::first();
        $departmentId = $department?->id;

        $query = Subject::with(['instructor', 'semester', 'enrollments', 'creator', 'approver'])
            ->where('department_id', $departmentId);

        if ($request->filled('semester_id')) {
            $query->where('semester_id', $request->semester_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(fn($q) => $q->where('name', 'like', "%{$search}%")->orWhere('code', 'like', "%{$search}%"));
        }

        $subjects   = $query->latest()->paginate(15);
        $semesters  = Semester::latest()->get();
        $instructors = User::instructors()->where('department_id', $departmentId)->active()->get();

        // Counts for status tabs
        $pendingCount  = Subject::where('department_id', $departmentId)->pendingApproval()->count();
        $returnedCount = Subject::where('department_id', $departmentId)->returnedForRevision()->count();

        return view('dept_head.subjects', compact(
            'department', 'subjects', 'semesters', 'instructors',
            'pendingCount', 'returnedCount'
        ));
    }

    /**
     * Store a newly created subject — submitted as PENDING APPROVAL.
     */
    public function store(Request $request)
    {
        $deptHead   = auth()->user();
        $department = $deptHead->department ?? Department::first();

        $validated = $request->validate([
            'code'          => ['required', 'string', 'max:20', 'unique:subjects,code'],
            'name'          => ['required', 'string', 'max:150'],
            'units'         => ['required', 'integer', 'min:1', 'max:10'],
            'semester_id'   => ['required', 'exists:semesters,id'],
            'instructor_id' => ['nullable', 'exists:users,id'],
            'description'   => ['nullable', 'string', 'max:500'],
        ]);

        $validated['department_id'] = $department->id;
        $validated['is_active']     = false;              // not active until Dean approves
        $validated['status']        = Subject::STATUS_PENDING;
        $validated['created_by']    = $deptHead->id;

        $subject = Subject::create($validated);

        // Notify the Dean of the college
        $this->notifyDean($subject, $department, $deptHead, 'new');

        AuditLog::log('SUBMIT_SUBJECT', 'Subject', $subject->id, null, [
            'code'          => $subject->code,
            'department_id' => $department->id,
        ]);

        return redirect()->route('dept-head.subjects.index')
            ->with('success', "Subject {$subject->code} submitted for Dean's approval.");
    }

    /**
     * Update a subject. If it was RETURNED, resubmit it as PENDING APPROVAL.
     */
    public function update(Request $request, Subject $subject)
    {
        $deptHead   = auth()->user();
        $department = $deptHead->department ?? Department::first();

        if ($subject->department_id !== $department->id) {
            abort(403, 'Unauthorized. You can only manage subjects in your department.');
        }

        // Prevent editing already-approved or rejected subjects (only returned or pending allowed)
        if ($subject->isApproved()) {
            return redirect()->route('dept-head.subjects.index')
                ->with('error', 'Approved subjects cannot be edited. Contact the Dean.');
        }

        if ($subject->isRejected()) {
            return redirect()->route('dept-head.subjects.index')
                ->with('error', 'Rejected subjects cannot be edited.');
        }

        $validated = $request->validate([
            'name'          => ['required', 'string', 'max:150'],
            'units'         => ['required', 'integer', 'min:1', 'max:10'],
            'semester_id'   => ['required', 'exists:semesters,id'],
            'instructor_id' => ['nullable', 'exists:users,id'],
            'description'   => ['nullable', 'string', 'max:500'],
        ]);

        $wasReturned = $subject->isReturned();

        // Reset status to pending when resubmitting
        $validated['status']           = Subject::STATUS_PENDING;
        $validated['rejection_reason'] = null;
        $validated['approved_by']      = null;
        $validated['approved_at']      = null;

        $subject->update($validated);

        if ($wasReturned) {
            $this->notifyDean($subject, $department, $deptHead, 'resubmit');
        }

        AuditLog::log('RESUBMIT_SUBJECT', 'Subject', $subject->id, null, [
            'code' => $subject->code,
        ]);

        return redirect()->route('dept-head.subjects.index')
            ->with('success', "Subject {$subject->code} resubmitted for Dean's approval.");
    }

    /**
     * Notify the Dean of a new or resubmitted subject request.
     */
    private function notifyDean(Subject $subject, $department, $deptHead, string $type): void
    {
        // Find the Dean for this department's college
        $college = $department->college;
        if (! $college) {
            return;
        }

        $dean = $college->deans()->where('is_active', true)->first();
        if (! $dean) {
            return;
        }

        $message = $type === 'resubmit'
            ? "Department Head {$deptHead->name} has revised and resubmitted subject \"{$subject->code} - {$subject->name}\" for your approval."
            : "Department Head {$deptHead->name} has proposed a new subject \"{$subject->code} - {$subject->name}\" ({$department->code}) that requires your approval.";

        Notification::create([
            'user_id' => $dean->id,
            'title'   => 'Subject Approval Request',
            'message' => $message,
            'type'    => 'info',
            'link'    => route('dean.approvals'),
        ]);
    }
}
