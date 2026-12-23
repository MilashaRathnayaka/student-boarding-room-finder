<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\OwnerProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class OwnerRegistrationController extends Controller
{
    public function create()
    {
        return Inertia::render('OwnerRegister');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'required|string|max:20',
            'password' => [
                'required',
                'confirmed',
                'min:8',
                'regex:/[A-Z]/',
                'regex:/[a-z]/',
                'regex:/[0-9]/',
                'regex:/[@#$%!&*]/',
            ],
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => 'owner',
            ]);

            OwnerProfile::create([
                'user_id' => $user->id,
                'full_name' => $validated['name'],
                'phone' => $validated['phone'],
                'verification_status' => 'pending',
            ]);
        });

        return redirect()
            ->route('owner.login')
            ->with('success', 'Owner account created successfully.');
    }
}
