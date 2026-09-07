<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\AssessmentCategory;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    /** Create a new category for a subject. */
    public function store(Request $request, Subject $subject)
    {
        $this->authorizeSubject($subject);

        $data = $request->validate([
            'name'       => ['required', 'string', 'max:100'],
            'weight'     => ['required', 'numeric', 'min:0', 'max:100'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $data['subject_id'] = $subject->id;
        $data['type']       = 'other';
        $data['sort_order'] = $data['sort_order']
            ?? (AssessmentCategory::where('subject_id', $subject->id)->max('sort_order') + 1);

        $category = AssessmentCategory::create($data);

        return response()->json([
            'success'  => true,
            'category' => [
                'id'         => $category->id,
                'name'       => $category->name,
                'weight'     => $category->weight,
                'sort_order' => $category->sort_order,
            ],
        ]);
    }

    /** Rename / re-weight an existing category. */
    public function update(Request $request, AssessmentCategory $category)
    {
        $this->authorizeCategory($category);

        $data = $request->validate([
            'name'   => ['required', 'string', 'max:100'],
            'weight' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        $category->update($data);

        return response()->json([
            'success'  => true,
            'category' => [
                'id'     => $category->id,
                'name'   => $category->name,
                'weight' => $category->weight,
            ],
        ]);
    }

    /** Delete a category — only if it has no assessments. */
    public function destroy(AssessmentCategory $category)
    {
        $this->authorizeCategory($category);

        if ($category->assessments()->exists()) {
            return response()->json([
                'success' => false,
                'message' => "Cannot delete \"{$category->name}\" — it still has assessments. Remove all assessments in this category first.",
            ], 422);
        }

        $category->delete();

        return response()->json(['success' => true]);
    }

    // ── Helpers ────────────────────────────────────────────────────────────

    private function authorizeSubject(Subject $subject): void
    {
        if ($subject->instructor_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403);
        }
    }

    private function authorizeCategory(AssessmentCategory $category): void
    {
        $subject = $category->subject;
        if ($subject->instructor_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403);
        }
    }
}
