<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Boarding;
use App\Models\Notification;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    // =========================
    // Save Booking Request
    // =========================
    public function store($id)
    {
        // Student login check
        if (!session()->has('student_id')) {

            return redirect()
                ->route('student.login')
                ->with('error', 'Please login first.');
        }

        // Check boarding exists
        $boarding = Boarding::findOrFail($id);

        // Prevent duplicate booking
        $exists = Booking::where('student_id', session('student_id'))
            ->where('boarding_id', $id)
            ->whereIn('status', ['pending', 'approved'])
            ->exists();

        if ($exists) {

            return back()
                ->with('error', 'You have already requested this boarding.');
        }

        // Save booking
        Booking::create([

            'student_id'   => session('student_id'),
            'boarding_id'  => $boarding->id,
            'booking_date' => now()->toDateString(),
            'status'       => 'pending',

        ]);

        // Create notification for student
        Notification::create([

            'student_id' => session('student_id'),

            'title' => 'Booking Request Sent',

            'message' => 'Your booking request for '
                . $boarding->boarding_name
                . ' has been sent successfully.',

            'type' => 'booking_sent',

            'is_read' => false,

        ]);

        return redirect()
            ->route('student.bookings')
            ->with('success', 'Booking request sent successfully!');
    }


    // =========================
    // Student Booking List
    // =========================
    public function index()
    {
        $bookings = Booking::where('student_id', session('student_id'))
            ->with('boarding')
            ->latest()
            ->get();

        return view('student.bookings', compact('bookings'));
    }


    // =========================
    // Owner Booking Requests
    // =========================
    public function ownerBookings()
    {
        $bookings = Booking::whereHas('boarding', function ($query) {

            $query->where('owner_id', session('owner_id'));

        })
        ->with(['student', 'boarding'])
        ->latest()
        ->get();

        return view('owner.bookings.index', compact('bookings'));
    }


    // =========================
    // Approve Booking
    // =========================
    public function approve($id)
    {
        $booking = Booking::whereHas('boarding', function ($query) {

            $query->where('owner_id', session('owner_id'));

        })
        ->with('boarding')
        ->findOrFail($id);


        $booking->status = 'approved';
        $booking->save();


        // Create approved notification
        Notification::create([

            'student_id' => $booking->student_id,

            'title' => 'Booking Approved',

            'message' => 'Your booking request for '
                . $booking->boarding->boarding_name
                . ' has been approved.',

            'type' => 'approved',

            'is_read' => false,

        ]);


        return redirect()
            ->route('owner.bookings')
            ->with('success', 'Booking Approved Successfully.');
    }


    // =========================
    // Reject Booking
    // =========================
    public function reject($id)
    {
        $booking = Booking::whereHas('boarding', function ($query) {

            $query->where('owner_id', session('owner_id'));

        })
        ->with('boarding')
        ->findOrFail($id);


        $booking->status = 'rejected';
        $booking->save();


        // Create rejected notification
        Notification::create([

            'student_id' => $booking->student_id,

            'title' => 'Booking Rejected',

            'message' => 'Your booking request for '
                . $booking->boarding->boarding_name
                . ' has been rejected.',

            'type' => 'rejected',

            'is_read' => false,

        ]);


        return redirect()
            ->route('owner.bookings')
            ->with('success', 'Booking Rejected Successfully.');
    }


    // =========================
    // Single Booking Details
    // =========================
    public function show($id)
    {
        $booking = Booking::with(['boarding', 'student'])
            ->where('student_id', session('student_id'))
            ->findOrFail($id);

        return view('student.bookings.show', compact('booking'));
    }
}