<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function show()
    {
        return view('contact_us');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'reason' => 'nullable|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        $contact = Contact::create([
            'name' => $request->name,
            'email' => $request->email,
            'reason' => $request->reason,
            'message' => $request->message,
        ]);

        // Send notification email to admin if mail is configured
        try {
            Mail::send('emails.contact', compact('contact'), function($message) use ($contact) {
                $message->to(config('mail.admin_email', 'admin@example.com'))
                        ->subject('New Contact Form Submission from ' . $contact->name);
            });
        } catch (\Exception $e) {
            // Continue if mail fails
        }

        return back()->with('success', 'Thank you for your message! We will get back to you soon.');
    }
}