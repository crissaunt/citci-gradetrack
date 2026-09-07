<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\College;
use App\Models\Department;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with(['department', 'college']);

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('student_id', 'like', "%{$search}%")
                  ->orWhere('employee_id', 'like', "%{$search}%");
            });
        }

        $users = $query->orderBy('name')->paginate(20)->withQueryString();
        $departments = Department::orderBy('name')->get();
        $colleges = College::orderBy('name')->get();

        return view('admin.users.index', compact('users', 'departments', 'colleges'));
    }

    public function create()
    {
        $departments = Department::orderBy('name')->get();
        $colleges = College::orderBy('name')->get();
        return view('admin.users.create', compact('departments', 'colleges'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'email'         => ['required', 'email', 'unique:users'],
            'password'      => ['required', 'min:8', 'confirmed'],
            'role'          => ['required', Rule::in(['system_admin', 'admin', 'dean', 'department_head', 'instructor', 'student'])],
            'college_id'    => ['nullable', 'exists:colleges,id'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'student_id'    => ['nullable', 'string', 'max:30', 'unique:users'],
            'employee_id'   => ['nullable', 'string', 'max:30', 'unique:users'],
            'year_level'    => ['nullable', Rule::in(['1st', '2nd', '3rd', '4th'])],
            'phone'         => ['nullable', 'string', 'max:20'],
        ]);

        $data['password'] = Hash::make($data['password']);
        $data['is_active'] = true;

        User::create($data);

        return redirect()->route('admin.users.index')
            ->with('success', 'User created successfully.');
    }

    public function edit(User $user)
    {
        $departments = Department::orderBy('name')->get();
        $colleges = College::orderBy('name')->get();
        return view('admin.users.edit', compact('user', 'departments', 'colleges'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'email'         => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'role'          => ['required', Rule::in(['system_admin', 'admin', 'dean', 'department_head', 'instructor', 'student'])],
            'college_id'    => ['nullable', 'exists:colleges,id'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'student_id'    => ['nullable', 'string', 'max:30', Rule::unique('users')->ignore($user->id)],
            'employee_id'   => ['nullable', 'string', 'max:30', Rule::unique('users')->ignore($user->id)],
            'year_level'    => ['nullable', Rule::in(['1st', '2nd', '3rd', '4th'])],
            'phone'         => ['nullable', 'string', 'max:20'],
        ]);

        if ($request->filled('password')) {
            $request->validate(['password' => ['min:8', 'confirmed']]);
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')
            ->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User deleted.');
    }

    public function toggleStatus(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);
        $status = $user->is_active ? 'activated' : 'deactivated';
        return back()->with('success', "User account has been {$status}.");
    }
}
