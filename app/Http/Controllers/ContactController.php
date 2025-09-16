<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    // Show the Contact Us form
    public function showForm()
    {
        return view('contact');
    }

    // Handle form submission
    public function submitForm(Request $request)
    {
        // Validate form input
        $validatedData = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email',
            'subject' => 'required|max:255',
            'message' => 'required',
        ]);
    
        // Save the form data into the database
        ContactMessage::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'subject' => $validatedData['subject'],
            'message' => $validatedData['message'],
        ]);
    
        // Flash success message
        session()->flash('success', 'Thank you for contacting us! Our team has received your message and will get back to you shortly. We appreciate your interest in YN International Travel & Tours.');
    
        // Redirect back to the form
        return redirect()->route('contact');
    }
}