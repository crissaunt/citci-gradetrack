<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use App\Models\User;
use App\Models\Department;
use App\Models\Semester;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SubjectController extends Controller
{
    public function index(Request $request)
    {
        $query = Subject::with(['instructor', 'department', 'semester']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        $subjects = $query->orderBy('code')->paginate(20)->withQueryString();
        $departments = Department::orderBy('name')->get();

        return view('admin.subjects.index', compact('subjects', 'departments'));
    }

    public function create()
    {
        $instructors = User::instructors()->active()->orderBy('name')->get();
        $departments = Department::orderBy('name')->get();
        $semesters = Semester::orderBy('id', 'desc')->take(6)->get();
        return view('admin.subjects.create', compact('instructors', 'departments', 'semesters'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code'          => ['required', 'string', 'max:20', 'unique:subjects'],
            'name'          => ['required', 'string', 'max:255'],
            'description'   => ['nullable', 'string'],
            'units'         => ['required', 'numeric', 'min:1', 'max:10'],
            'instructor_id' => ['required', 'exists:users,id'],
            'department_id' => ['required', 'exists:departments,id'],
            'semester_id'   => ['required', 'exists:semesters,id'],
        ]);

        $data['is_active'] = true;
        Subject::create($data);

        return redirect()->route('admin.subjects.index')
            ->with('success', 'Subject created successfully.');
    }

    public function edit(Subject $subject)
    {
        $instructors = User::instructors()->active()->orderBy('name')->get();
        $departments = Department::orderBy('name')->get();
        $semesters = Semester::orderBy('id', 'desc')->take(6)->get();
        return view('admin.subjects.edit', compact('subject', 'instructors', 'departments', 'semesters'));
    }

    public function update(Request $request, Subject $subject)
    {
        $data = $request->validate([
            'code'          => ['required', 'string', 'max:20', Rule::unique('subjects')->ignore($subject->id)],
            'name'          => ['required', 'string', 'max:255'],
            'description'   => ['nullable', 'string'],
            'units'         => ['required', 'numeric', 'min:1', 'max:10'],
            'instructor_id' => ['required', 'exists:users,id'],
            'department_id' => ['required', 'exists:departments,id'],
            'semester_id'   => ['required', 'exists:semesters,id'],
        ]);

        $subject->update($data);
        return redirect()->route('admin.subjects.index')->with('success', 'Subject updated.');
    }

    public function destroy(Subject $subject)
    {
        $subject->update(['is_active' => false]);
        return back()->with('success', 'Subject deactivated.');
    }

    /**
     * Enroll a list of students into a subject.
     */
    public function enrollStudents(Request $request, Subject $subject)
    {
        $request->validate([
            'student_ids'   => ['required', 'array'],
            'student_ids.*' => ['exists:users,id'],
        ]);

        foreach ($request->student_ids as $studentId) {
            Enrollment::firstOrCreate([
                'student_id'  => $studentId,
                'subject_id'  => $subject->id,
                'semester_id' => $subject->semester_id,
            ], ['status' => 'enrolled']);
        }

        return back()->with('success', count($request->student_ids) . ' student(s) enrolled.');
    }
}
