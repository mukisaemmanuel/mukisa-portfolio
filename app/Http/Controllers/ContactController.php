<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMessage;

class ContactController extends Controller
{
    /**
     * Handle the incoming contact form submission.
     */
    public function submit(Request $request)
    {
        // 1. Validation logic
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10',
        ]);

        try {
            // 2. Send the Email
            // Note: Update 'admin@mukisasystems.com' to your actual receiving email
            Mail::to('emukisa782@gmail.com')->send(new ContactMessage($validated));

            // 3. Return a JSON response for the frontend AJAX
            return response()->json([
                'status'  => 'success',
                'message' => 'Your message has been received! We will be in touch shortly.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Something went wrong. Please try again later.'
            ], 500);
        }
    }
}