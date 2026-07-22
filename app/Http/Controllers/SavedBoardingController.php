<?php

namespace App\Http\Controllers;

use App\Models\SavedBoarding;
use App\Models\Boarding;


class SavedBoardingController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Saved Places List
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        if (!session()->has('student_id')) {
            return redirect()
                ->route('student.login')
                ->with('error', 'Please login first.');
        }

        $savedBoardings = SavedBoarding::where(
            'student_id',
            session('student_id')
        )
            ->with('boarding')
            ->latest()
            ->get();

        return view(
            'student.saved-boardings',
            compact('savedBoardings')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Save Boarding
    |--------------------------------------------------------------------------
    */

    public function store($id)
    {
        if (!session()->has('student_id')) {
            return redirect()
                ->route('student.login')
                ->with('error', 'Please login first.');
        }

        Boarding::findOrFail($id);

        $exists = SavedBoarding::where(
            'student_id',
            session('student_id')
        )
            ->where('boarding_id', $id)
            ->exists();

        if ($exists) {
            return back()
                ->with('error', 'This boarding is already saved.');
        }

        SavedBoarding::create([
            'student_id' => session('student_id'),
            'boarding_id' => $id,
        ]);

        return back()
            ->with('success', 'Boarding saved successfully!');
    }


    /*
    |--------------------------------------------------------------------------
    | Remove Saved Boarding
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        if (!session()->has('student_id')) {
            return redirect()
                ->route('student.login')
                ->with('error', 'Please login first.');
        }

        $savedBoarding = SavedBoarding::where(
            'student_id',
            session('student_id')
        )
            ->where('boarding_id', $id)
            ->firstOrFail();

        $savedBoarding->delete();

        return back()
            ->with('success', 'Boarding removed from saved places.');
    }
}