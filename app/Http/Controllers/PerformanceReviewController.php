<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\PerformanceReview;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PerformanceReviewController extends Controller
{
    public function store(Request $request, Employee $employee): RedirectResponse
    {
        $validated = $request->validate([
            'period' => 'required|string|max:255',
            'review_date' => 'required|date',
            'rating' => 'nullable|integer|min:1|max:5',
            'strengths' => 'nullable|string',
            'areas_for_improvement' => 'nullable|string',
            'goals' => 'nullable|string',
            'comments' => 'nullable|string',
            'status' => 'required|in:draft,acknowledged',
        ]);

        $validated['reviewer_id'] = auth()->id();

        $employee->performanceReviews()->create($validated);

        return back()->with('success', 'Evaluare adăugată cu succes.');
    }

    public function update(Request $request, Employee $employee, PerformanceReview $review): RedirectResponse
    {
        $validated = $request->validate([
            'period' => 'required|string|max:255',
            'review_date' => 'required|date',
            'rating' => 'nullable|integer|min:1|max:5',
            'strengths' => 'nullable|string',
            'areas_for_improvement' => 'nullable|string',
            'goals' => 'nullable|string',
            'comments' => 'nullable|string',
            'status' => 'required|in:draft,acknowledged',
        ]);

        $review->update($validated);

        return back()->with('success', 'Evaluare actualizată cu succes.');
    }

    public function destroy(Employee $employee, PerformanceReview $review): RedirectResponse
    {
        abort_if($review->employee_id !== $employee->id, 404);

        $review->delete();

        return back()->with('success', 'Evaluare ștearsă cu succes.');
    }
}
