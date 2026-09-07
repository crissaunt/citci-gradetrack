<?php

namespace App\Http\Controllers\DeptHead;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Subject;
use App\Models\Forecast;
use App\Models\AcademicPeriod;
use App\Models\Department;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $deptHead = auth()->user();
        $department = $deptHead->department ?? Department::first();
        $departmentId = $department?->id;

        // Scoped Statistics for this Department
        $stats = [
            'total_students'    => User::students()->where('department_id', $departmentId)->active()->count(),
            'total_instructors' => User::instructors()->where('department_id', $departmentId)->active()->count(),
            'total_subjects'    => Subject::where('department_id', $departmentId)->active()->count(),
            'at_risk_students'  => Forecast::atRisk()
                                    ->whereHas('student', fn($q) => $q->where('department_id', $departmentId))
                                    ->distinct('student_id')
                                    ->count(),
        ];

        // Instructors teaching in this department with load count
        $instructors = User::instructors()
            ->with(['taughtSubjects' => fn($q) => $q->where('department_id', $departmentId)])
            ->withCount(['taughtSubjects' => fn($q) => $q->where('department_id', $departmentId)])
            ->where('department_id', $departmentId)
            ->active()
            ->get();

        // Department at-risk students
        $recentForecasts = Forecast::with(['student', 'subject'])
            ->where('is_at_risk', true)
            ->whereHas('student', fn($q) => $q->where('department_id', $departmentId))
            ->latest()
            ->take(10)
            ->get();

        $activePeriod = AcademicPeriod::where('is_active', true)->first();
        $mlServiceOnline = app(\App\Services\ForecastService::class)->checkHealth();

        return view('dept_head.dashboard', compact('department', 'stats', 'instructors', 'recentForecasts', 'activePeriod', 'mlServiceOnline'));
    }

    /**
     * View students belonging to this department.
     */
    public function students(Request $request)
    {
        $deptHead = auth()->user();
        $department = $deptHead->department ?? Department::first();

        $query = User::students()
            ->with(['enrolledSubjects'])
            ->where('department_id', $department?->id);

        if ($request->filled('year_level')) {
            $query->where('year_level', $request->year_level);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(fn($q) => $q->where('name', 'like', "%{$search}%")->orWhere('student_id', 'like', "%{$search}%"));
        }

        $students = $query->paginate(20);

        return view('dept_head.students', compact('department', 'students'));
    }
}
