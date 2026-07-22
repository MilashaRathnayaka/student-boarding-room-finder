<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    // Save contact message
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'user_type' => 'required|in:student,owner,other',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        Contact::create($validated);

        return redirect()
            ->route('contact')
            ->with('success', 'Your message has been sent successfully.');
    }

    public function index()
{
    $contacts = Contact::latest()->get();

    return view('admin.contacts.index', compact('contacts'));
}
}