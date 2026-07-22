<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Booking;
use App\Models\Review;
use App\Models\Notification;
use App\Models\SavedBoarding;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Page
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        return view('student.register');
    }


    /*
    |--------------------------------------------------------------------------
    | Save Student
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $request->validate([

            'student_id' =>
                'required|string|max:255|unique:students,student_id',

            'full_name' =>
                'required|string|max:255',

            'email' =>
                'required|email|unique:students,email',

            'phone' =>
                'required|string|max:20',

            'nic' =>
                'required|string|max:20|unique:students,nic',

            'gender' =>
                'required',

            'university' =>
                'required|string|max:255',

            'course' =>
                'required|string|max:255',

            'address' =>
                'required|string',

            'username' =>
                'required|string|max:255|unique:students,username',

            'password' => [
                'required',
                'confirmed',
                'min:8',
                'regex:/[A-Z]/',
                'regex:/[a-z]/',
                'regex:/[0-9]/',
                'regex:/[@#$%!&*]/',
            ],
        ], [
            'password.min' => 'Password must be at least 8 characters.',
            'password.regex' => 'Password must contain at least one uppercase letter, one lowercase letter, one number, and one special character (e.g. @, #, $, %, !, &, *).',
        ]);


        Student::create([

            'student_id' => $request->student_id,

            'full_name' => $request->full_name,

            'email' => $request->email,

            'phone' => $request->phone,

            'nic' => $request->nic,

            'gender' => $request->gender,

            'university' => $request->university,

            'course' => $request->course,

            'address' => $request->address,

            'username' => $request->username,

            'password' => Hash::make($request->password),
        ]);


        return redirect()
            ->route('student.login')
            ->with(
                'success',
                'Registration Successful! Please login to continue.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | Student Dashboard
    |--------------------------------------------------------------------------
    */

    public function dashboard()
    {
        if (!session()->has('student_id')) {

            return redirect()
                ->route('student.login')
                ->with('error', 'Please login as a student.');
        }


        $studentId = session('student_id');


        // Booking Count
        $bookingCount = Booking::where(
            'student_id',
            $studentId
        )->count();


        // Review Count
        $reviewCount = Review::where(
            'student_id',
            $studentId
        )->count();


        // Unread Notification Count
        $notificationCount = Notification::where(
            'student_id',
            $studentId
        )
            ->where('is_read', false)
            ->count();


        // Saved Places Count
        $savedPlacesCount = SavedBoarding::where(
            'student_id',
            $studentId
        )->count();


        // Recent Bookings
        $recentBookings = Booking::where(
            'student_id',
            $studentId
        )
            ->with('boarding')
            ->latest()
            ->take(5)
            ->get();


        return view(
            'student.dashboard',
            compact(
                'bookingCount',
                'reviewCount',
                'notificationCount',
                'savedPlacesCount',
                'recentBookings'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Profile Page
    |--------------------------------------------------------------------------
    */

    public function profile()
    {
        if (!session()->has('student_id')) {

            return redirect()
                ->route('student.login')
                ->with('error', 'Please login first.');
        }


        $student = Student::find(
            session('student_id')
        );


        if (!$student) {

            session()->flush();

            return redirect()
                ->route('student.login')
                ->with('error', 'Student account not found.');
        }


        return view(
            'student.profile',
            compact('student')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Edit Profile Page
    |--------------------------------------------------------------------------
    */

    public function editProfile()
    {
        if (!session()->has('student_id')) {

            return redirect()
                ->route('student.login')
                ->with('error', 'Please login first.');
        }


        $student = Student::find(
            session('student_id')
        );


        if (!$student) {

            session()->flush();

            return redirect()
                ->route('student.login')
                ->with('error', 'Student account not found.');
        }


        return view(
            'student.edit-profile',
            compact('student')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Update Profile
    |--------------------------------------------------------------------------
    */

    public function update(Request $request)
    {
        if (!session()->has('student_id')) {

            return redirect()
                ->route('student.login')
                ->with('error', 'Please login first.');
        }


        $student = Student::find(
            session('student_id')
        );


        if (!$student) {

            session()->flush();

            return redirect()
                ->route('student.login')
                ->with('error', 'Student account not found.');
        }


        $request->validate([

            'full_name' =>
                'required|string|max:255',

            'phone' =>
                'required|string|max:20',

            'university' =>
                'required|string|max:255',

            'course' =>
                'required|string|max:255',

            'address' =>
                'required|string',

            'profile_image' =>
                'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);


        // Update Profile Information

        $student->full_name =
            $request->full_name;

        $student->phone =
            $request->phone;

        $student->university =
            $request->university;

        $student->course =
            $request->course;

        $student->address =
            $request->address;


        /*
        |--------------------------------------------------------------------------
        | Profile Image Upload
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('profile_image')) {

            // Delete Old Image

            if (
                $student->profile_image &&
                File::exists(
                    public_path($student->profile_image)
                )
            ) {

                File::delete(
                    public_path($student->profile_image)
                );
            }


            $image =
                $request->file('profile_image');


            $imageName =
                time() . '_' .
                $student->id . '.' .
                $image->getClientOriginalExtension();


            // Create Folder If Not Exists

            if (
                !File::exists(
                    public_path('uploads/students')
                )
            ) {

                File::makeDirectory(
                    public_path('uploads/students'),
                    0755,
                    true
                );
            }


            // Move Image

            $image->move(
                public_path('uploads/students'),
                $imageName
            );


            // Save Image Path

            $student->profile_image =
                'uploads/students/' . $imageName;
        }


        $student->save();


        /*
        |--------------------------------------------------------------------------
        | Update Session Data
        |--------------------------------------------------------------------------
        */

        session([

            'student_name' =>
                $student->full_name,

            'student_phone' =>
                $student->phone,

            'student_university' =>
                $student->university,

            'student_course' =>
                $student->course,

            'student_address' =>
                $student->address,
        ]);


        return redirect()
            ->route('student.profile')
            ->with(
                'success',
                'Profile updated successfully!'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | Forgot Password Page
    |--------------------------------------------------------------------------
    */

    public function forgotPassword()
    {
        return view('student.forgot-password');
    }


    /*
    |--------------------------------------------------------------------------
    | Reset Password
    |--------------------------------------------------------------------------
    */

    public function resetPassword(Request $request)
    {
        $request->validate([

            'email' =>
                'required|email',

            'password' => [
                'required',
                'confirmed',
                'min:8',
                'regex:/[A-Z]/',
                'regex:/[a-z]/',
                'regex:/[0-9]/',
                'regex:/[@#$%!&*]/',
            ],
        ], [
            'password.min' => 'Password must be at least 8 characters.',
            'password.regex' => 'Password must contain at least one uppercase letter, one lowercase letter, one number, and one special character (e.g. @, #, $, %, !, &, *).',
        ]);


        $student = Student::where(
            'email',
            $request->email
        )->first();


        if (!$student) {

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Username or Email is incorrect.'
                );
        }


        $student->password =
            Hash::make($request->password);


        $student->save();


        return redirect()
            ->route('student.login')
            ->with(
                'success',
                'Password reset successfully. Please login with your new password.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | Change Password Page
    |--------------------------------------------------------------------------
    */

    public function changePassword()
    {
        if (!session()->has('student_id')) {

            return redirect()
                ->route('student.login')
                ->with('error', 'Please login first.');
        }


        return view('student.change-password');
    }


    /*
    |--------------------------------------------------------------------------
    | Update Password
    |--------------------------------------------------------------------------
    */

    public function updatePassword(Request $request)
    {
        if (!session()->has('student_id')) {

            return redirect()
                ->route('student.login')
                ->with('error', 'Please login first.');
        }


        $request->validate([

            'current_password' =>
                'required',

            'new_password' => [
                'required',
                'confirmed',
                'min:8',
                'regex:/[A-Z]/',
                'regex:/[a-z]/',
                'regex:/[0-9]/',
                'regex:/[@#$%!&*]/',
            ],
        ], [
            'new_password.min' => 'New password must be at least 8 characters.',
            'new_password.regex' => 'New password must contain at least one uppercase letter, one lowercase letter, one number, and one special character (e.g. @, #, $, %, !, &, *).',
        ]);


        $student = Student::find(
            session('student_id')
        );


        if (!$student) {

            session()->flush();

            return redirect()
                ->route('student.login')
                ->with('error', 'Student account not found.');
        }


        if (
            !Hash::check(
                $request->current_password,
                $student->password
            )
        ) {

            return back()
                ->with(
                    'error',
                    'Current password is incorrect.'
                );
        }


        $student->password =
            Hash::make($request->new_password);


        $student->save();


        return redirect()
            ->route('student.profile')
            ->with(
                'success',
                'Password changed successfully.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | Delete Profile Photo
    |--------------------------------------------------------------------------
    */

    public function deletePhoto()
    {
        if (!session()->has('student_id')) {

            return redirect()
                ->route('student.login')
                ->with('error', 'Please login first.');
        }


        $student = Student::find(
            session('student_id')
        );


        if (!$student) {

            session()->flush();

            return redirect()
                ->route('student.login')
                ->with('error', 'Student account not found.');
        }


        if (
            $student->profile_image &&
            File::exists(
                public_path($student->profile_image)
            )
        ) {

            File::delete(
                public_path($student->profile_image)
            );
        }


        $student->profile_image = null;


        $student->save();


        return redirect()
            ->route('student.profile')
            ->with(
                'success',
                'Profile photo deleted successfully.'
            );
    }
}