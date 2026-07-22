<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    // Show My Reviews
    public function index()
    {
        if (!session()->has('student_id')) {
            return redirect()->route('student.login');
        }

        $reviews = Review::where('student_id', session('student_id'))
            ->with('boarding')
            ->latest()
            ->get();

        return view('student.bookings.reviews', compact('reviews'));
    }

    // Store Review
    public function store(Request $request)
    {
        if (!session()->has('student_id')) {
            return redirect()->route('student.login');
        }

        $request->validate([
            'boarding_id' => 'required|exists:boardings,id',
            'rating'      => 'required|integer|min:1|max:5',
            'comment'     => 'required|string|max:500',
        ]);

        // Check duplicate review
        $review = Review::where('student_id', session('student_id'))
            ->where('boarding_id', $request->boarding_id)
            ->first();

        if ($review) {
            return back()->with('error', 'You have already submitted a review for this boarding.');
        }

        Review::create([
            'student_id' => session('student_id'),
            'boarding_id' => $request->boarding_id,
            'rating'      => $request->rating,
            'comment'     => $request->comment,
        ]);

        return back()->with('success', 'Review submitted successfully!');
    }
}