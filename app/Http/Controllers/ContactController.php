<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|in:general,sacraments,ministries,events,donations,support,other',
            'message' => 'required|string|min:10|max:5000',
        ]);

        Contact::create($validated);

        return redirect()->back()->with('success', 'Thank you! Your message has been received. We will get back to you shortly.');
    }
}
