<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Registration;

class RegistrationController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'email' => 'required|email',
            'home_address' => 'required|string',
            'package_name' => 'required|string',
            'description' => 'nullable|string',
        ]);

        Registration::create($validated);

        return back()->with('success', 'Registration submitted successfully! We will contact you soon.');
    }
}
