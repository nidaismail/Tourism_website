<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use App\Models\Inquiry;
use Illuminate\Support\Facades\Mail;
use App\Mail\InquiryUserMail;
use App\Mail\InquiryAdminMail;

class HomeController extends Controller
{
    public function index()
    {
        return view('index');
    }
    
    public function index2()
    {
        return view('index2');
    }

    public function index3()
    {
        return view('index3');
    }
        public function showForm()
    {
        return view('inquiry');
    }
public function store(Request $request)
{
    $request->validate([
        'full_name' => 'required|string|max:255',
        'email' => 'required|email',
        'phone' => 'required|string|max:20',
        'location' => 'required|string|max:255',
        'destination' => 'required|string|max:255',

        'purpose' => 'required|array',
        'purpose.*' => 'string|in:Leisure,Medical Tourism,Corporate,Religious,Study,Other',

        'start_date' => 'required|date',
        'end_date' => 'required|date|after_or_equal:start_date',

        'travelers' => 'required|integer|min:1',
        'traveler_counts' => 'required|array',
        'traveler_counts.adult' => 'nullable|integer|min:0',
        'traveler_counts.child' => 'nullable|integer|min:0',
        'traveler_counts.senior' => 'nullable|integer|min:0',

        'accommodation' => 'required|string|max:1000',

        'services' => 'required|array',
        'services.*' => 'string|in:Flight,Hotel,Visa,Insurance,Ground Transport,Other',

        'medical' => 'nullable|string|max:1000',
        'budget' => 'required|string|max:100',
        'comments' => 'nullable|string',

        'referral' => 'nullable|string|in:Website,Social Media,Referral,Search,Advertisement,Other',
        'social_platform' => 'nullable|string|in:Facebook,Instagram,LinkedIn,YouTube,TikTok',
        'social_handle' => 'nullable|string|max:255',

        'agree' => 'required|accepted',
    ]);

    $counts = $request->traveler_counts;
    $total = ($counts['adult'] ?? 0) + ($counts['child'] ?? 0) + ($counts['senior'] ?? 0);

    if ($total != $request->travelers) {
        return back()->withErrors([
            'traveler_counts' => 'Sum of adults, children, and seniors must equal total travelers.'
        ])->withInput();
    }

    $inquiry = \App\Models\Inquiry::create([
        'full_name' => $request->full_name,
        'email' => $request->email,
        'phone' => $request->phone,
        'location' => $request->location,
        'destination' => $request->destination,
        'purpose' => json_encode($request->purpose),
        'start_date' => $request->start_date,
        'end_date' => $request->end_date,
        'travelers' => $request->travelers,
        'traveler_type' => json_encode($request->traveler_counts),
        'accommodation' => $request->accommodation,
        'services' => json_encode($request->services),
        'medical' => $request->medical,
        'budget' => $request->budget,
        'comments' => $request->comments,
        'referral' => $request->referral,
        'social_handle' => $request->social_handle,
        'social_platform' => $request->social_platform,
        'agree' => 1,
    ]);

    $emailData = [
        'full_name' => $request->full_name,
        'email' => $request->email,
        'phone' => $request->phone,
        'location' => $request->location,
        'destination' => $request->destination,
        'purpose' => $request->purpose,
        'start_date' => $request->start_date,
        'end_date' => $request->end_date,
        'travelers' => $request->travelers,
        'traveler_counts' => $request->traveler_counts,
        'accommodation' => $request->accommodation,
        'services' => $request->services,
        'medical' => $request->medical,
        'budget' => $request->budget,
        'comments' => $request->comments,
        'referral' => $request->referral,
        'social_platform' => $request->social_platform,
        'social_handle' => $request->social_handle,
    ];

    // ✅ User confirmation email
    Mail::to($request->email)->send(new InquiryUserMail($emailData));

    // ✅ Admin notification email
    Mail::to('appointment@yninternational.com.pk')->send(new InquiryAdminMail($emailData));

    return redirect()->route('index')->with('success', 'Inquiry submitted successfully! A confirmation email has been sent.');
}
public function index4()
    {
        return view('index3');
    }
    public function about()
    {
        return view('about');
    }

    public function destination()
    {
        return view('destination');
    }

    public function destinationdetails()
    {
        return view('destinationdetails');
    }

    public function tour()
    {
        return view('tour');
    }

    public function tourdetails()
    {
        return view('tourdetails');
    }

    public function blog()
    {
        return view('blog');
    }

    public function blogdetails()
    {
        return view('blogdetails');
    }
  public function Acibadem()
    {
        return view('Ac覺badem');
    }
    public function Cosmetics()
    {
        return view('Cosmetics');
    }
    public function wellness()
    {
        return view('Wellness');
    }
    public function contact()
    {
        return view('contact');
    }
    public function faqs()
    {
        return view('faqs');
    }
}
