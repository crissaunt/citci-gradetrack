<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use App\Models\Forecast;
use App\Models\Enrollment;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $instructor = Auth::user();

        $subjects = Subject::with(['semester', 'department'])
            ->where('instructor_id', $instructor->id)
            ->active()
            ->get();

        // For each subject, get enrollment count and at-risk count
        $subjectStats = $subjects->map(function ($subject) {
            $enrolled = Enrollment::where('subject_id', $subject->id)->count();
            $atRisk   = Forecast::where('subject_id', $subject->id)
                ->where('is_at_risk', true)
                ->distinct('student_id')
                ->count();

            return [
                'subject'  => $subject,
                'enrolled' => $enrolled,
                'at_risk'  => $atRisk,
            ];
        });

        $recentAtRisk = Forecast::with(['student', 'subject'])
            ->whereIn('subject_id', $subjects->pluck('id'))
            ->where('is_at_risk', true)
            ->latest()
            ->take(6)
            ->get();

        return view('instructor.dashboard', compact('subjectStats', 'recentAtRisk'));
    }
}
