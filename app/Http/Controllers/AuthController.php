<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Owner;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // =====================================================
    // COMMON LOGIN PAGE
    // =====================================================

    public function login()
    {
        return view('auth.login');
    }


    // =====================================================
    // COMMON LOGIN AUTHENTICATE
    // =====================================================

    public function authenticate(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required|min:6',
        ], [
            'username.required' => 'Username is required.',
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 6 characters.',
        ]);


        // =================================================
        // CHECK STUDENT
        // =================================================

        $student = Student::where(
            'username',
            $request->username
        )->first();


        if (
            $student &&
            Hash::check(
                $request->password,
                $student->password
            )
        ) {

            session()->flush();


            session([

                'student_id' => $student->id,

                'student_name' => $student->full_name,

                'student_email' => $student->email,

                'student_phone' => $student->phone,

                'student_gender' => $student->gender,

                'student_university' => $student->university,

                'student_course' => $student->course,

                'student_address' => $student->address,

                'student_username' => $student->username,

                'user_role' => 'student',

            ]);


            return redirect()
                ->route('student.dashboard')
                ->with(
                    'success',
                    'Student Login Successful!'
                );
        }


        // =================================================
        // CHECK OWNER
        // =================================================

        $owner = Owner::where(
            'username',
            $request->username
        )->first();


        if (
            $owner &&
            Hash::check(
                $request->password,
                $owner->password
            )
        ) {

            session()->flush();


            session([

                'owner_id' => $owner->id,

                'owner_name' => $owner->full_name,

                'owner_email' => $owner->email,

                'owner_username' => $owner->username,

                'user_role' => 'owner',

            ]);


            return redirect()
                ->route('owner.dashboard')
                ->with(
                    'success',
                    'Owner Login Successful!'
                );
        }


        // =================================================
        // CHECK ADMIN
        // =================================================

        $admin = Admin::where(
            'username',
            $request->username
        )->first();


        if (
            $admin &&
            Hash::check(
                $request->password,
                $admin->password
            )
        ) {

            session()->flush();


            session([

                'admin_id' => $admin->id,

                'admin_username' => $admin->username,

                'user_role' => 'admin',

            ]);


            return redirect()
                ->route('admin.dashboard')
                ->with(
                    'success',
                    'Admin Login Successful!'
                );
        }


        // =================================================
        // INVALID COMMON LOGIN
        // =================================================

        return back()
            ->withInput(
                $request->only('username')
            )
            ->with(
                'error',
                'Invalid Username or Password.'
            );
    }


    // =====================================================
    // STUDENT LOGIN PAGE
    // =====================================================

    public function studentLogin()
    {
        return view('auth.student-login');
    }


    // =====================================================
    // STUDENT AUTHENTICATE
    // EMAIL + PASSWORD
    // =====================================================

    public function studentAuthenticate(Request $request)
    {
        // =================================================
        // VALIDATION
        // =================================================

        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ], [
            'email.required' => 'Email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 6 characters.',
        ]);


        // =================================================
        // FIND STUDENT BY EMAIL
        // =================================================

        $student = Student::where(
            'email',
            $request->email
        )->first();


        // =================================================
        // CHECK PASSWORD
        // =================================================

        if (
            $student &&
            Hash::check(
                $request->password,
                $student->password
            )
        ) {

            // Keep selected boarding ID
            $boardingId = $request->boarding_id;


            // Clear previous session
            session()->flush();


            // Create student session
            session([

                'student_id' => $student->id,

                'student_name' => $student->full_name,

                'student_email' => $student->email,

                'student_phone' => $student->phone,

                'student_gender' => $student->gender,

                'student_university' => $student->university,

                'student_course' => $student->course,

                'student_address' => $student->address,

                'student_username' => $student->username,

                'user_role' => 'student',

            ]);


            // =================================================
            // REDIRECT TO SELECTED BOARDING
            // =================================================

            if (!empty($boardingId)) {

                return redirect()
                    ->route(
                        'boardings.show',
                        $boardingId
                    )
                    ->with(
                        'success',
                        'Student Login Successful!'
                    );
            }


            // =================================================
            // NORMAL STUDENT DASHBOARD REDIRECT
            // =================================================

            return redirect()
                ->route('student.dashboard')
                ->with(
                    'success',
                    'Student Login Successful!'
                );
        }


        // =================================================
        // INVALID STUDENT LOGIN
        // =================================================

        return back()
            ->withInput(
                $request->only(
                    'email',
                    'boarding_id'
                )
            )
            ->with(
                'error',
                'Invalid Email or Password.'
            );
    }


    // =====================================================
    // OWNER LOGIN PAGE
    // =====================================================

    public function ownerLogin()
    {
        return \Inertia\Inertia::render('OwnerLogin');
    }


    // =====================================================
    // OWNER AUTHENTICATE
    // EMAIL + PASSWORD
    // =====================================================

    public function ownerAuthenticate(Request $request)
    {
        // =================================================
        // VALIDATION
        // =================================================

        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ], [
            'email.required' => 'Email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 6 characters.',
        ]);


        // =================================================
        // FIND OWNER BY EMAIL
        // =================================================

        $owner = Owner::where(
            'email',
            $request->email
        )->first();


        // =================================================
        // CHECK OWNER PASSWORD
        // =================================================

        if (
            $owner &&
            Hash::check(
                $request->password,
                $owner->password
            )
        ) {

            // Clear previous session
            session()->flush();


            // Create owner session
            session([

                'owner_id' => $owner->id,

                'owner_name' => $owner->full_name,

                'owner_email' => $owner->email,

                'owner_username' => $owner->username,

                'user_role' => 'owner',

            ]);


            // =================================================
            // OWNER DASHBOARD REDIRECT
            // =================================================

            return redirect()
                ->route('owner.dashboard')
                ->with(
                    'success',
                    'Owner Login Successful!'
                );
        }


        // =================================================
        // INVALID OWNER LOGIN
        // =================================================

        return back()
            ->withInput(
                $request->only('email')
            )
            ->with(
                'error',
                'Invalid Email or Password.'
            );
    }


    // =====================================================
    // ADMIN LOGIN PAGE
    // =====================================================

    public function adminLogin()
    {
        return view('auth.admin-login');
    }


    // =====================================================
    // ADMIN AUTHENTICATE
    // USERNAME + PASSWORD
    // =====================================================

    public function adminAuthenticate(Request $request)
    {
        // =================================================
        // VALIDATION
        // =================================================

        $request->validate([
            'username' => 'required',
            'password' => 'required|min:6',
        ], [
            'username.required' => 'Username is required.',
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 6 characters.',
        ]);


        // =================================================
        // FIND ADMIN BY USERNAME
        // =================================================

        $admin = Admin::where(
            'username',
            $request->username
        )->first();


        // =================================================
        // CHECK ADMIN PASSWORD
        // =================================================

        if (
            $admin &&
            Hash::check(
                $request->password,
                $admin->password
            )
        ) {

            // Clear previous session
            session()->flush();


            // Create admin session
            session([

                'admin_id' => $admin->id,

                'admin_username' => $admin->username,

                'user_role' => 'admin',

            ]);


            // =================================================
            // ADMIN DASHBOARD REDIRECT
            // =================================================

            return redirect()
                ->route('admin.dashboard')
                ->with(
                    'success',
                    'Admin Login Successful!'
                );
        }


        // =================================================
        // INVALID ADMIN LOGIN
        // =================================================

        return back()
            ->withInput(
                $request->only('username')
            )
            ->with(
                'error',
                'Invalid Username or Password.'
            );
    }


    // =====================================================
    // COMMON LOGOUT
    // =====================================================

    public function logout()
    {
        session()->flush();


        return redirect()
            ->route('login')
            ->with(
                'success',
                'Logged out successfully.'
            );
    }
}