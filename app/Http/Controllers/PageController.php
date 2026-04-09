<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inquiry;

class PageController extends Controller
{
    public function home() { return view('pages.home'); }
    public function services() { return view('pages.services'); }
    public function about() { return view('pages.about'); }
    public function locations() { return view('pages.locations'); }
    public function sellYourCar() { return view('pages.sell-your-car'); }
    public function contact() { return view('pages.contact'); }
    public function features() { return view('pages.features'); }
    
    public function admin() 
    { 
        $inquiries = Inquiry::orderBy('created_at', 'desc')->get();
        return view('pages.admin', compact('inquiries')); 
    }

    public function storeInquiry(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:50',
            'email' => 'nullable|email',
            'car_make' => 'nullable|string|max:100',
            'car_model' => 'nullable|string|max:100',
            'car_year' => 'nullable|string|max:4',
            'car_condition' => 'nullable|string|max:100',
            'message' => 'nullable|string',
            'type' => 'nullable|string|max:50'
        ]);

        $inquiry = Inquiry::create($validated);

        // Send Email Notification
        try {
            \Illuminate\Support\Facades\Mail::to(env('NOTIFY_EMAIL', 'info@carempire.co.nz'))->send(new \App\Mail\InquiryReceived($inquiry));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Mail sending failed: ' . $e->getMessage());
        }
        
        return back()->with('success', 'Thank you! Your inquiry has been received. We will contact you shortly and give you the best cash quote!');
    }
}
