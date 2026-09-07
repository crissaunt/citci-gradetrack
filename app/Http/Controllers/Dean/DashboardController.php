<?php

namespace App\Http\Controllers\Dean;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Subject;
use App\Models\Forecast;
use App\Models\AcademicPeriod;
use App\Models\Department;
use App\Models\College;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $dean = auth()->user();
        $college = $dean->college;

        // If no college is explicitly assigned to this dean, fallback to first college
        if (!$college) {
            $college = College::first();
        }

        $departmentIds = $college ? $college->departments()->pluck('id')->toArray() : [];

        // Scoped Statistics for this Dean's College
        $stats = [
            'total_departments' => count($departmentIds),
            'total_students'    => User::students()->whereIn('department_id', $departmentIds)->active()->count(),
            'total_instructors' => User::instructors()->whereIn('department_id', $departmentIds)->active()->count(),
            'total_subjects'    => Subject::whereIn('department_id', $departmentIds)->active()->count(),
            'at_risk_students'  => Forecast::atRisk()
                                    ->whereHas('student', fn($q) => $q->whereIn('department_id', $departmentIds))
                                    ->distinct('student_id')
                                    ->count(),
        ];

        // Recent at-risk forecasts within this Dean's College
        $recentForecasts = Forecast::with(['student.department', 'subject'])
            ->where('is_at_risk', true)
            ->whereHas('student', fn($q) => $q->whereIn('department_id', $departmentIds))
            ->latest()
            ->take(10)
            ->get();

        // Department breakdown
        $departments = Department::withCount([
            'users as student_count' => fn($q) => $q->where('role', 'student')->where('is_active', true),
            'users as instructor_count' => fn($q) => $q->where('role', 'instructor')->where('is_active', true),
            'subjects as subject_count' => fn($q) => $q->where('is_active', true),
        ])->whereIn('id', $departmentIds)->get();

        $activePeriod = AcademicPeriod::where('is_active', true)->first();
        $mlServiceOnline = app(\App\Services\ForecastService::class)->checkHealth();

        return view('dean.dashboard', compact('college', 'stats', 'departments', 'recentForecasts', 'activePeriod', 'mlServiceOnline'));
    }
}
