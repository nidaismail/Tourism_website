<?php

namespace App\Http\Controllers;

use App\Models\NotesFeedback;
use Illuminate\Http\Request;

class NotesFeedbackController extends Controller
{
    // Store method to save notes and feedback
    public function store(Request $request)
    {
        // Validate the incoming data
        $request->validate([
            'note' => 'required|string|max:255', // Validate 'note' to be a string and max 255 characters
            'feedback' => 'required|string|max:255', // Validate 'feedback' to be a string and max 255 characters
        ]);

        // Create a new record in the NotesFeedback table
        NotesFeedback::create([
            'note' => $request->note,
            'feedback' => $request->feedback,
            'reservation_id' => $request->reservation_id, // Add this line
        ]);

        // Redirect back with a success message
        return redirect()->back()->with('success', 'Note and feedback saved successfully!');
    }
}
