<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    // Store review from public form
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'   => 'required|string|max:100',
            'email'  => 'required|email|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'required|string|max:1000',
        ]);

        // Store review with default is_approved = false
        Review::create($validated + ['is_approved' => false]);

        return redirect()->back()->with('success', 'Thank you for your review! It will be published after approval.');
    }

    // Admin: View all reviews paginated
    public function index()
    {
        $reviews = Review::latest()->paginate(10);
        return view('admin.reviews.index', compact('reviews'));
    }

    // Admin: Approve a review (using route model binding)
public function approve($id)
{
    $review = Review::findOrFail($id);
    $review->is_approved = true;
    $review->save();

    return redirect()->back()->with('success', 'Review approved successfully.');
}


    // Admin: Bulk delete reviews
    public function bulkDelete(Request $request)
    {
        $ids = $request->input('ids');

        if (!$ids || !is_array($ids) || count($ids) === 0) {
            return redirect()->route('admin.reviews.index')->with('error', 'No reviews selected for deletion.');
        }

        Review::whereIn('id', $ids)->delete();

        return redirect()->route('admin.reviews.index')->with('success', 'Selected reviews deleted successfully.');
    }

    // Public: Show approved reviews
    public function showReviews()
    {
        $reviews = Review::where('is_approved', true)->latest()->get();
        return view('layouts.showreviews', compact('reviews'));
    }
}
