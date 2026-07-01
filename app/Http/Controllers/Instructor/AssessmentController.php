<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Models\AssessmentCategory;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AssessmentController extends Controller
{
    public function store(Request $request, Subject $subject)
    {
        $this->authorizeSubject($subject);

        $data = $request->validate([
            'name'                   => ['required', 'string', 'max:255'],
            'assessment_category_id' => ['required', 'exists:assessment_categories,id'],
            'total_score'            => ['required', 'numeric', 'min:1'],
            'date_given'             => ['nullable', 'date'],
            'sort_order'             => ['nullable', 'integer'],
            'quarter'                => ['required', 'integer', 'between:1,4'],
        ]);

        $data['subject_id'] = $subject->id;

        Assessment::create($data);
        return back()->with('success', 'Assessment created.');
    }

    public function update(Request $request, Assessment $assessment)
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'total_score' => ['required', 'numeric', 'min:1'],
            'date_given'  => ['nullable', 'date'],
            'sort_order'  => ['nullable', 'integer'],
        ]);

        $assessment->update($data);
        return back()->with('success', 'Assessment updated.');
    }

    public function destroy(Assessment $assessment)
    {
        $assessment->delete();
        return back()->with('success', 'Assessment deleted.');
    }

    private function authorizeSubject(Subject $subject): void
    {
        if ($subject->instructor_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403);
        }
    }
}
