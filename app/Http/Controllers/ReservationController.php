<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;
use App\Models\Feedback;
use App\Models\Inquiry;
use App\Models\ContactMessage;

class ReservationController extends Controller
{
    /**
     * Show the reservation form.
     */
    public function create()
    {
        return view('index');
    }

    /**
     * Store a new reservation in the database.
     */
    public function store(Request $request)
    {
        // Validate incoming data
        $data = $request->validate([
            'phone' => 'required|string|min:12|max:20',
            'destination' => 'required|string|max:100',
            'guest' => 'required|integer|min:1',
        ], [
            'phone.min' => 'Please enter the number in correct format i.e. (923005678910)',
            'phone.max' => 'Phone number cannot be longer than 20 digits.',
        ]);
    
        // Create reservation
        Reservation::create($data);
    
        // Redirect back with success message
        return redirect()
        ->route('index')
        ->with('success', 'Thank you for trusting us with your travel plans! Our team will get in touch with you shortly to make your journey unforgettable. We appreciate your interest in YN International Travel & Tours.');
    }
    
    /**
     * Display a listing of reservations.
     */
    public function index()
    {
        $reservations = Reservation::latest()->paginate(10);
        return view('reservations.index', compact('reservations'));
    }

    /**
     * Show a single reservation.
     */
    public function show($id)
    {
        $reservation = Reservation::with(['notesFeedback', 'contactMessages'])->findOrFail($id);
    
        return view('reservations.show', compact('reservation'));
    }
    public function view()
    {
        $reservations = Reservation::latest()->get();
        $contacts     = ContactMessage::latest()->get();  // ← load contacts here
        $inquiries = Inquiry::all();
        // Pass both into showreservation view
        return view('showreservation', compact('reservations','contacts','inquiries'));
    }
    /**
     * Optionally, if using --resource, add edit/update/destroy methods here.
     */
}