<?php

namespace App\Http\Controllers;

use App\Models\Boarding;
use Illuminate\Http\Request;

class BoardingController extends Controller
{
    // ========================================
    // STUDENT BOARDING LIST + SEARCH + FILTER
    // ========================================

    public function index(Request $request)
    {
        // Approved boardings only
        $query = Boarding::where('status', 'approved');


        // Search by Boarding Name
        if ($request->filled('search')) {

            $query->where(
                'boarding_name',
                'LIKE',
                '%' . $request->search . '%'
            );
        }


        // Search by Location
        if ($request->filled('location')) {

            $query->where(
                'location',
                'LIKE',
                '%' . $request->location . '%'
            );
        }


        // Filter by Minimum Price
        if ($request->filled('min_price')) {

            $query->where(
                'price',
                '>=',
                $request->min_price
            );
        }


        // Filter by Maximum Price
        if ($request->filled('price')) {

            $query->where(
                'price',
                '<=',
                $request->price
            );
        }


        // Filter by Facilities
        if ($request->filled('facilities')) {

            foreach ($request->facilities as $facility) {

                $query->where(
                    'facilities',
                    'LIKE',
                    '%' . $facility . '%'
                );
            }
        }


        // Get Boarding Results
        $boardings = $query
            ->latest()
            ->get();


        return view(
            'student.boardings.index',
            compact('boardings')
        );
    }


    // ========================================
    // SINGLE BOARDING DETAILS
    // ========================================

    public function show($id)
    {
        $boarding = Boarding::where(
            'status',
            'approved'
        )
            ->with([
                'reviews.student'
            ])
            ->findOrFail($id);


        return view(
            'student.boardings.show',
            compact('boarding')
        );
    }


    // ========================================
    // BOARDING DETAILS PAGE
    // ========================================

    public function details()
    {
        $boardings = Boarding::where(
            'status',
            'approved'
        )
            ->latest()
            ->get();


        return view(
            'student.boardings.boarding-details',
            compact('boardings')
        );
    }
}