<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\Owner;
use App\Models\Boarding;
use Inertia\Inertia;


class OwnerController extends Controller
{
    // =====================================================
    // OWNER REGISTRATION PAGE
    // =====================================================

        public function create()
        {
            return Inertia::render('OwnerRegister');
        }
    // =====================================================
    // SAVE OWNER REGISTRATION
    // =====================================================

    public function store(Request $request)
    {
        $request->validate([

            'full_name' => 'required|string|max:255',

            'email' =>
                'required|email|unique:owners,email',

            'phone' =>
                'required|string|max:20',

            'nic' =>
                'required|unique:owners,nic',

            'address' =>
                'required|string',

            'username' =>
                'required|unique:owners,username',

            'password' => [
                'required',
                'confirmed',
                'min:8',
                'regex:/[A-Z]/',
                'regex:/[a-z]/',
                'regex:/[0-9]/',
                'regex:/[@#$%!&*]/',
            ],

            'gn_certificate' =>
                'required|file',

            'residence_certificate' =>
                'required|file',

            'police_report' =>
                'required|file',

        ], [
            'password.min' => 'Password must be at least 8 characters.',
            'password.regex' => 'Password must contain at least one uppercase letter, one lowercase letter, one number, and one special character (e.g. @, #, $, %, !, &, *).',
        ]);


        $gnCertificate = $request
            ->file('gn_certificate')
            ->store('owners/gn', 'public');


        $residenceCertificate = $request
            ->file('residence_certificate')
            ->store('owners/residence', 'public');


        $policeReport = $request
            ->file('police_report')
            ->store('owners/police', 'public');


        Owner::create([

            'full_name' =>
                $request->full_name,

            'email' =>
                $request->email,

            'phone' =>
                $request->phone,

            'nic' =>
                $request->nic,

            'address' =>
                $request->address,

            'username' =>
                $request->username,

            'password' =>
                Hash::make($request->password),

            'gn_certificate' =>
                $gnCertificate,

            'residence_certificate' =>
                $residenceCertificate,

            'police_report' =>
                $policeReport,

            'status' =>
                'pending',

        ]);


        return redirect()
            ->route('owner.login')
            ->with(
                'success',
                'Owner registration submitted successfully! Please login after your account is approved.'
            );
    }


    // =====================================================
    // OWNER DASHBOARD
    // =====================================================

    public function dashboard()
    {
        if (!session()->has('owner_id')) {

            return redirect()
                ->route('owner.login')
                ->with(
                    'error',
                    'Please login as a boarding owner.'
                );
        }


        $ownerId = session('owner_id');


        $totalBoardings = Boarding::where(
            'owner_id',
            $ownerId
        )->count();


        $pendingBoardings = Boarding::where(
            'owner_id',
            $ownerId
        )
            ->where('status', 'pending')
            ->count();


        $approvedBoardings = Boarding::where(
            'owner_id',
            $ownerId
        )
            ->where('status', 'approved')
            ->count();


        $rejectedBoardings = Boarding::where(
            'owner_id',
            $ownerId
        )
            ->where('status', 'rejected')
            ->count();


        $recentBoardings = Boarding::where(
            'owner_id',
            $ownerId
        )
            ->latest()
            ->take(5)
            ->get();


        return view(
            'owner.dashboard',
            compact(
                'totalBoardings',
                'pendingBoardings',
                'approvedBoardings',
                'rejectedBoardings',
                'recentBoardings'
            )
        );
    }


    // =====================================================
    // MY BOARDINGS
    // =====================================================

    public function boardings()
    {
        if (!session()->has('owner_id')) {

            return redirect()
                ->route('owner.login')
                ->with(
                    'error',
                    'Please login as a boarding owner.'
                );
        }


        $boardings = Boarding::where(
            'owner_id',
            session('owner_id')
        )
            ->latest()
            ->get();


        return view(
            'owner.boardings.index',
            compact('boardings')
        );
    }


    // =====================================================
    // ADD BOARDING PAGE
    // =====================================================

    public function createBoarding()
    {
        if (!session()->has('owner_id')) {

            return redirect()
                ->route('owner.login')
                ->with(
                    'error',
                    'Please login as a boarding owner.'
                );
        }


        return view('owner.boardings.create');
    }


    // =====================================================
    // SAVE NEW BOARDING
    // =====================================================

    public function storeBoarding(Request $request)
    {
        if (!session()->has('owner_id')) {

            return redirect()
                ->route('owner.login')
                ->with(
                    'error',
                    'Please login as a boarding owner.'
                );
        }


        $request->validate([

            'boarding_name' =>
                'required|string|max:255',

            'owner_name' =>
                'required|string|max:255',

            'email' =>
                'required|email|max:255',

            'phone' =>
                'required|string|max:20',

            'location' =>
                'required|string|max:255',

            'price' =>
                'required|numeric|min:0',

            'available_rooms' =>
                'required|integer|min:0',

            'facilities' =>
                'nullable|array',

            'facilities.*' =>
                'string',

            'description' =>
                'required|string',

            'image' =>
                'nullable|image|mimes:jpg,jpeg,png|max:2048',

        ]);


        // IMAGE
        $image = null;


        if ($request->hasFile('image')) {

            $image = $request
                ->file('image')
                ->store(
                    'boardings',
                    'public'
                );
        }


        // FACILITIES ARRAY TO STRING
        $facilities = null;


        if ($request->has('facilities')) {

            $facilities = implode(
                ',',
                $request->facilities
            );
        }


        Boarding::create([

            'owner_id' =>
                session('owner_id'),

            'boarding_name' =>
                $request->boarding_name,

            'owner_name' =>
                $request->owner_name,

            'email' =>
                $request->email,

            'phone' =>
                $request->phone,

            'location' =>
                $request->location,

            'price' =>
                $request->price,

            'available_rooms' =>
                $request->available_rooms,

            'facilities' =>
                $facilities,

            'description' =>
                $request->description,

            'image' =>
                $image,

            'status' =>
                'pending',

        ]);


        return redirect()
            ->route('owner.boardings')
            ->with(
                'success',
                'Boarding submitted successfully. Waiting for Admin Approval.'
            );
    }


    // =====================================================
    // VIEW OWNER BOARDING
    // =====================================================

    public function showBoarding($id)
    {
        if (!session()->has('owner_id')) {

            return redirect()
                ->route('owner.login')
                ->with(
                    'error',
                    'Please login as a boarding owner.'
                );
        }


        $boarding = Boarding::where(
            'id',
            $id
        )
            ->where(
                'owner_id',
                session('owner_id')
            )
            ->firstOrFail();


        return view(
            'owner.boardings.show',
            compact('boarding')
        );
    }
// =====================================================
// MANAGE BOARDING PAGE
// =====================================================

public function manageBoarding($id)
{
    if (!session()->has('owner_id')) {

        return redirect()
            ->route('owner.login')
            ->with(
                'error',
                'Please login as a boarding owner.'
            );
    }

    $boarding = Boarding::where('id', $id)
        ->where('owner_id', session('owner_id'))
        ->firstOrFail();

    return view(
        'owner.boardings.manage',
        compact('boarding')
    );
}

    // =====================================================
    // EDIT BOARDING PAGE
    // =====================================================

    public function editBoarding($id)
    {
        if (!session()->has('owner_id')) {

            return redirect()
                ->route('owner.login')
                ->with(
                    'error',
                    'Please login as a boarding owner.'
                );
        }


        $boarding = Boarding::where(
            'id',
            $id
        )
            ->where(
                'owner_id',
                session('owner_id')
            )
            ->firstOrFail();


        return view(
            'owner.boardings.edit',
            compact('boarding')
        );
    }


    // =====================================================
    // UPDATE BOARDING
    // =====================================================

    public function updateBoarding(Request $request, $id)
    {
        if (!session()->has('owner_id')) {

            return redirect()
                ->route('owner.login')
                ->with(
                    'error',
                    'Please login as a boarding owner.'
                );
        }


        $boarding = Boarding::where(
            'id',
            $id
        )
            ->where(
                'owner_id',
                session('owner_id')
            )
            ->firstOrFail();


        $request->validate([

            'boarding_name' =>
                'required|string|max:255',

            'owner_name' =>
                'required|string|max:255',

            'email' =>
                'required|email|max:255',

            'phone' =>
                'required|string|max:20',

            'location' =>
                'required|string|max:255',

            'price' =>
                'required|numeric|min:0',

            'available_rooms' =>
                'required|integer|min:0',

            'facilities' =>
                'nullable|array',

            'facilities.*' =>
                'string',

            'description' =>
                'required|string',

            'image' =>
                'nullable|image|mimes:jpg,jpeg,png|max:2048',

        ]);


        // KEEP OLD IMAGE
        $image = $boarding->image;


        // NEW IMAGE UPLOAD
        if ($request->hasFile('image')) {

            // DELETE OLD IMAGE
            if (
                $boarding->image &&
                Storage::disk('public')
                    ->exists($boarding->image)
            ) {

                Storage::disk('public')
                    ->delete($boarding->image);
            }


            // SAVE NEW IMAGE
            $image = $request
                ->file('image')
                ->store(
                    'boardings',
                    'public'
                );
        }


        // FACILITIES
        $facilities = null;


        if ($request->has('facilities')) {

            $facilities = implode(
                ',',
                $request->facilities
            );
        }


        // UPDATE BOARDING
        $boarding->update([

            'boarding_name' =>
                $request->boarding_name,

            'owner_name' =>
                $request->owner_name,

            'email' =>
                $request->email,

            'phone' =>
                $request->phone,

            'location' =>
                $request->location,

            'price' =>
                $request->price,

            'available_rooms' =>
                $request->available_rooms,

            'facilities' =>
                $facilities,

            'description' =>
                $request->description,

            'image' =>
                $image,

        ]);


        return redirect()
            ->route('owner.boardings')
            ->with(
                'success',
                'Boarding updated successfully.'
            );
    }


    // =====================================================
    // DELETE BOARDING
    // =====================================================

    public function deleteBoarding($id)
    {
        if (!session()->has('owner_id')) {

            return redirect()
                ->route('owner.login')
                ->with(
                    'error',
                    'Please login as a boarding owner.'
                );
        }


        $boarding = Boarding::where(
            'id',
            $id
        )
            ->where(
                'owner_id',
                session('owner_id')
            )
            ->firstOrFail();


        // DELETE IMAGE
        if (
            $boarding->image &&
            Storage::disk('public')
                ->exists($boarding->image)
        ) {

            Storage::disk('public')
                ->delete($boarding->image);
        }


        // DELETE BOARDING
        $boarding->delete();


        return redirect()
            ->route('owner.boardings')
            ->with(
                'success',
                'Boarding deleted successfully.'
            );
    }


    // =====================================================
    // FORGOT PASSWORD PAGE
    // =====================================================

    public function forgotPassword()
    {
        return view(
            'owner.forgot-password'
        );
    }


    // =====================================================
    // RESET PASSWORD
    // =====================================================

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


        $owner = Owner::where(
            'email',
            $request->email
        )->first();


        if (!$owner) {

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Username or Email is incorrect.'
                );
        }


        $owner->password =
            Hash::make(
                $request->password
            );


        $owner->save();


        return redirect()
            ->route('owner.login')
            ->with(
                'success',
                'Password reset successfully. Please login with your new password.'
            );
    }

    // =====================================================
// OWNER PROFILE PAGE
// =====================================================

public function profile()
{
    if (!session()->has('owner_id')) {

        return redirect()
            ->route('owner.login')
            ->with('error', 'Please login as a boarding owner.');
    }

    $owner = Owner::findOrFail(session('owner_id'));

    return view(
        'owner.profile',
        compact('owner')
    );
}


// =====================================================
// OWNER EDIT PROFILE PAGE
// =====================================================

public function editProfile()
{
    if (!session()->has('owner_id')) {

        return redirect()
            ->route('owner.login')
            ->with('error', 'Please login as a boarding owner.');
    }

    $owner = Owner::findOrFail(session('owner_id'));

    return view(
        'owner.edit-profile',
        compact('owner')
    );
}


// =====================================================
// UPDATE OWNER PROFILE
// =====================================================

public function updateProfile(Request $request)
{
    if (!session()->has('owner_id')) {

        return redirect()
            ->route('owner.login')
            ->with('error', 'Please login as a boarding owner.');
    }

    $owner = Owner::findOrFail(session('owner_id'));


    $request->validate([

        'full_name' =>
            'required|string|max:255',

        'email' =>
            'required|email|max:255|unique:owners,email,' . $owner->id,

        'phone' =>
            'required|string|max:20',

        'address' =>
            'required|string',

        'profile_image' =>
            'nullable|image|mimes:jpg,jpeg,png|max:2048',

    ]);


    // Keep current profile image
    $profileImage = $owner->profile_image;


    // Upload new profile image
    if ($request->hasFile('profile_image')) {

        // Delete old profile image
        if (
            $owner->profile_image &&
            Storage::disk('public')->exists($owner->profile_image)
        ) {

            Storage::disk('public')
                ->delete($owner->profile_image);
        }


        // Save new profile image
        $profileImage = $request
            ->file('profile_image')
            ->store(
                'owners/profile',
                'public'
            );
    }


    $owner->update([

        'full_name' =>
            $request->full_name,

        'email' =>
            $request->email,

        'phone' =>
            $request->phone,

        'address' =>
            $request->address,

        'profile_image' =>
            $profileImage,

    ]);


    // Update session name
    session([
        'owner_name' => $owner->full_name
    ]);

dd($owner->fresh());
    return redirect()
        ->route('owner.profile')
        ->with(
            'success',
            'Profile updated successfully.'
        );
}


// =====================================================
// DELETE OWNER PROFILE PHOTO
// =====================================================

public function deleteProfilePhoto()
{
    if (!session()->has('owner_id')) {

        return redirect()
            ->route('owner.login')
            ->with('error', 'Please login as a boarding owner.');
    }


    $owner = Owner::findOrFail(
        session('owner_id')
    );


    if (
        $owner->profile_image &&
        Storage::disk('public')->exists($owner->profile_image)
    ) {

        Storage::disk('public')
            ->delete($owner->profile_image);
    }


    $owner->profile_image = null;

    $owner->save();


    return redirect()
        ->route('owner.profile')
        ->with(
            'success',
            'Profile photo removed successfully.'
        );
}


}