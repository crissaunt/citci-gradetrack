<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Subject;
use App\Models\Forecast;
use App\Models\Grade;
use App\Models\Enrollment;
use App\Models\AcademicPeriod;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_students'     => User::students()->active()->count(),
            'total_instructors'  => User::instructors()->active()->count(),
            'total_subjects'     => Subject::active()->count(),
            'at_risk_students'   => Forecast::atRisk()->distinct('student_id')->count(),
        ];

        $recentForecasts = Forecast::with(['student', 'subject'])
            ->where('is_at_risk', true)
            ->latest()
            ->take(8)
            ->get();

        $activePeriod = AcademicPeriod::where('is_active', true)->first();
        $mlServiceOnline = app(\App\Services\ForecastService::class)->checkHealth();

        // Grade distribution overview
        $gradeDistribution = $this->getGradeDistribution($activePeriod);

        return view('admin.dashboard', compact('stats', 'recentForecasts', 'activePeriod', 'gradeDistribution', 'mlServiceOnline'));
    }

    private function getGradeDistribution($activePeriod): array
    {
        if (!$activePeriod) return [];

        // Count students by their overall performance tier (approximated from grade summaries)
        $counts = \App\Models\GradeSummary::where('semester_id', $activePeriod->semester_id ?? null)
            ->selectRaw("
                SUM(CASE WHEN weighted_average >= 90 THEN 1 ELSE 0 END) as excellent,
                SUM(CASE WHEN weighted_average >= 80 AND weighted_average < 90 THEN 1 ELSE 0 END) as good,
                SUM(CASE WHEN weighted_average >= 70 AND weighted_average < 80 THEN 1 ELSE 0 END) as average,
                SUM(CASE WHEN weighted_average < 70 THEN 1 ELSE 0 END) as poor
            ")
            ->first();

        return [
            ['label' => 'Excellent (90–100)', 'value' => $counts->excellent ?? 0, 'color' => '#22c55e'],
            ['label' => 'Good (80–89)',        'value' => $counts->good ?? 0,      'color' => '#3b82f6'],
            ['label' => 'Average (70–79)',     'value' => $counts->average ?? 0,   'color' => '#f59e0b'],
            ['label' => 'Below Average (<70)', 'value' => $counts->poor ?? 0,      'color' => '#ef4444'],
        ];
    }
}
