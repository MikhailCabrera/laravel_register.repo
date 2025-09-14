<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RegistrationController extends Controller
{
    /**
     * Display the registration form
     */
    public function showRegistrationForm()
    {
        return view('registration.form');
    }

    /**
     * Process the registration form submission
     */
    public function processRegistration(Request $request)
    {
        // Validate the form data
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|regex:/^[0-9]{10,15}$/',
            'password' => 'required|min:8|confirmed',
            'dob' => 'required|date|before:-18 years',
            'agree_terms' => 'required|accepted'
        ], [
            'dob.before' => 'You must be at least 18 years old to register.',
            'agree_terms.accepted' => 'You must accept the terms and conditions.'
        ]);

        // If validation fails, redirect back with errors
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // If validation passes, show success page with data
        return view('registration.success', [
            'userData' => $request->only(['name', 'email', 'phone', 'dob'])
        ]);
    }
}
