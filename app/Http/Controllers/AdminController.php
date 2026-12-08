<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Models\Student;
use App\Models\Owner;
use App\Models\Boarding;
use App\Models\Booking;
use Illuminate\Http\Request;


class AdminController extends Controller
{
    // =========================
    // Admin Dashboard
    // =========================

  
public function dashboard()
{
    // Admin Login Check
    if (!session()->has('admin_id') || session('user_role') !== 'admin') {
        return redirect()
            ->route('admin.login')
            ->with('error', 'Please login as an administrator.');
    }

    $students = Student::count();

    $owners = Owner::count();

    $boardings = Boarding::count();

    $pendingOwners = Owner::where('status', 'pending')->count();

    $pendingBoardings = Boarding::where('status', 'pending')->count();

    $bookings = Booking::count();

    return Inertia::render('Admin/Dashboard', [
        'statistics' => [
            'students' => $students,
            'owners' => $owners,
            'boardings' => $boardings,
            'pendingOwners' => $pendingOwners,
            'pendingBoardings' => $pendingBoardings,
            'bookings' => $bookings,
        ],
        'adminUsername' => session('admin_username'),
    ]);
}


    // =========================
    // Pending Boardings
    // =========================

    public function pendingBoardings()
    {
        // Admin Login Check
        if (!session()->has('admin_id')) {

            return redirect()
                ->route('admin.login')
                ->with('error', 'Please login as an administrator.');
        }


        $boardings = Boarding::where(
            'status',
            'pending'
        )
            ->latest()
            ->get();


        return view(
            'admin.pending-boardings',
            compact('boardings')
        );
    }

    // =========================
// View Boarding Details
// =========================

public function showBoarding($id)
{
    // Admin Login Check
    if (!session()->has('admin_id')) {

        return redirect()
            ->route('admin.login')
            ->with('error', 'Please login as an administrator.');
    }

    $boarding = Boarding::with('owner')
        ->findOrFail($id);

    return view(
        'admin.view-boarding',
        compact('boarding')
    );
}


    // =========================
    // Approve Boarding
    // =========================

    public function approveBoarding($id)
    {
        // Admin Login Check
        if (!session()->has('admin_id')) {

            return redirect()
                ->route('admin.login')
                ->with('error', 'Please login as an administrator.');
        }


        $boarding = Boarding::findOrFail($id);

        $boarding->status = 'approved';

        $boarding->save();


        return redirect()
            ->back()
            ->with(
                'success',
                'Boarding Approved Successfully.'
            );
    }


    // =========================
    // Reject Boarding
    // =========================

    public function rejectBoarding($id)
    {
        // Admin Login Check
        if (!session()->has('admin_id')) {

            return redirect()
                ->route('admin.login')
                ->with('error', 'Please login as an administrator.');
        }


        $boarding = Boarding::findOrFail($id);

        $boarding->status = 'rejected';

        $boarding->save();


        return redirect()
            ->back()
            ->with(
                'success',
                'Boarding Rejected Successfully.'
            );
    }


    // =========================
    // Pending Owners
    // =========================

    public function pendingOwners()
    {
        // Admin Login Check
        if (!session()->has('admin_id')) {
            return redirect()
                ->route('admin.login')
                ->with('error', 'Please login as an administrator.');
        }

        $owners = Owner::where('status', 'pending')
            ->latest()
            ->get();

        return view('admin.pending-owners', compact('owners'));
    }


    // =========================
    // Approve Owner
    // =========================

    public function approveOwner($id)
    {
        // Admin Login Check
        if (!session()->has('admin_id')) {
            return redirect()
                ->route('admin.login')
                ->with('error', 'Please login as an administrator.');
        }

        $owner = Owner::findOrFail($id);
        $owner->status = 'approved';
        $owner->save();

        return redirect()
            ->back()
            ->with('success', 'Owner Account Approved Successfully.');
    }


    // =========================
    // Reject Owner
    // =========================

    public function rejectOwner($id)
    {
        // Admin Login Check
        if (!session()->has('admin_id')) {
            return redirect()
                ->route('admin.login')
                ->with('error', 'Please login as an administrator.');
        }

        $owner = Owner::findOrFail($id);
        $owner->status = 'rejected';
        $owner->save();

        return redirect()
            ->back()
            ->with('success', 'Owner Account Rejected Successfully.');
    }

    // =========================
// Approved Boardings
// =========================

public function approvedBoardings()
{
    // Admin Login Check
    if (!session()->has('admin_id')) {

        return redirect()
            ->route('admin.login')
            ->with('error', 'Please login as an administrator.');
    }

    $boardings = Boarding::where('status', 'approved')
        ->latest()
        ->get();

    return view(
        'admin.approved-boardings',
        compact('boardings')
    );
}

// =========================
// Students Management
// =========================

public function students()
{
    // Admin Login Check
    if (!session()->has('admin_id')) {

        return redirect()
            ->route('admin.login')
            ->with('error', 'Please login as an administrator.');
    }

    $students = Student::latest()
        ->get();

    return view(
        'admin.students',
        compact('students')
    );
}

// =========================
// View Student Details
// =========================

public function showStudent($id)
{
    // Admin Login Check
    if (!session()->has('admin_id')) {

        return redirect()
            ->route('admin.login')
            ->with('error', 'Please login as an administrator.');
    }

    $student = Student::findOrFail($id);

    return view(
        'admin.student-details',
        compact('student')
    );
}

// =========================
// Edit Student
// =========================

public function editStudent($id)
{
    // Admin Login Check
    if (!session()->has('admin_id')) {

        return redirect()
            ->route('admin.login')
            ->with('error', 'Please login as an administrator.');
    }

    $student = Student::findOrFail($id);

    return view(
        'admin.edit-student',
        compact('student')
    );
}

// =========================
// Update Student
// =========================

public function updateStudent(Request $request, $id)
{
    // Admin Login Check
    if (!session()->has('admin_id')) {

        return redirect()
            ->route('admin.login')
            ->with('error', 'Please login as an administrator.');
    }

    $student = Student::findOrFail($id);

    $request->validate([

        'full_name' => 'required|string|max:255',

        'email' =>
            'required|email|max:255|unique:students,email,' . $student->id,

        'phone' =>
            'required|string|max:20',

        'gender' =>
            'required|string|max:50',

        'university' =>
            'required|string|max:255',

        'course' =>
            'required|string|max:255',

        'address' =>
            'required|string',

        'username' =>
            'required|string|max:255|unique:students,username,' . $student->id,

    ]);

    $student->update([

        'full_name' => $request->full_name,

        'email' => $request->email,

        'phone' => $request->phone,

        'gender' => $request->gender,

        'university' => $request->university,

        'course' => $request->course,

        'address' => $request->address,

        'username' => $request->username,

    ]);

    return redirect()
        ->route('admin.students.show', $student->id)
        ->with(
            'success',
            'Student information updated successfully.'
        );
}
// =========================
// Delete Student
// =========================

public function deleteStudent($id)
{
    // Admin Login Check
    if (!session()->has('admin_id')) {

        return redirect()
            ->route('admin.login')
            ->with('error', 'Please login as an administrator.');
    }

    $student = Student::findOrFail($id);

    $student->delete();

    return redirect()
        ->route('admin.students')
        ->with(
            'success',
            'Student account deleted successfully.'
        );
}

// =========================
// Owners Management
// =========================

public function owners()
{
    // Admin Login Check
    if (!session()->has('admin_id')) {

        return redirect()
            ->route('admin.login')
            ->with('error', 'Please login as an administrator.');
    }

    $owners = Owner::latest()
        ->get();

    return view(
        'admin.owners',
        compact('owners')
    );
}

// =========================
// View Owner Details
// =========================

public function showOwner($id)
{
    // Admin Login Check
    if (!session()->has('admin_id')) {

        return redirect()
            ->route('admin.login')
            ->with('error', 'Please login as an administrator.');
    }

    $owner = Owner::findOrFail($id);

    return view(
        'admin.owner-details',
        compact('owner')
    );
}

// =========================
// Edit Owner
// =========================

public function editOwner($id)
{
    // Admin Login Check
    if (!session()->has('admin_id')) {

        return redirect()
            ->route('admin.login')
            ->with('error', 'Please login as an administrator.');
    }

    $owner = Owner::findOrFail($id);

    return view(
        'admin.edit-owner',
        compact('owner')
    );
}

// =========================
// Update Owner
// =========================

public function updateOwner(Request $request, $id)
{
    // Admin Login Check
    if (!session()->has('admin_id')) {

        return redirect()
            ->route('admin.login')
            ->with('error', 'Please login as an administrator.');
    }

    $owner = Owner::findOrFail($id);

    $request->validate([

        'full_name' =>
            'required|string|max:255',

        'email' =>
            'required|email|max:255|unique:owners,email,' . $owner->id,

        'phone' =>
            'required|string|max:20',

        'nic' =>
            'required|string|unique:owners,nic,' . $owner->id,

        'username' =>
            'required|string|max:255|unique:owners,username,' . $owner->id,

        'address' =>
            'required|string',

    ]);

    $owner->update([

        'full_name' => $request->full_name,

        'email' => $request->email,

        'phone' => $request->phone,

        'nic' => $request->nic,

        'username' => $request->username,

        'address' => $request->address,

    ]);

    return redirect()
        ->route('admin.owners.show', $owner->id)
        ->with(
            'success',
            'Owner information updated successfully.'
        );
}

// =========================
// Bookings Management
// =========================

public function bookings()
{
    // Admin Login Check
    if (!session()->has('admin_id')) {

        return redirect()
            ->route('admin.login')
            ->with('error', 'Please login as an administrator.');
    }

    $bookings = Booking::with([
            'student',
            'boarding'
        ])
        ->latest()
        ->get();

    return view(
        'admin.bookings',
        compact('bookings')
    );
}

// =========================
// View Booking Details
// =========================

public function showBooking($id)
{
    // Admin Login Check
    if (!session()->has('admin_id')) {

        return redirect()
            ->route('admin.login')
            ->with('error', 'Please login as an administrator.');
    }

    $booking = Booking::with([
        'student',
        'boarding'
    ])->findOrFail($id);

    return view(
        'admin.booking-details',
        compact('booking')
    );
}

}