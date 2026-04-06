<?php

namespace App\Http\Controllers;

use App\Models\Newsletter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use App\Mail\NewsletterWelcome;
use App\Mail\NewsletterUnsubscribe;

class NewsletterController extends Controller
{
    public function subscribe(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|max:255',
            'name' => 'nullable|string|max:255'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Please provide a valid email address.'
            ], 422);
        }

        $email = $request->input('email');
        $name = $request->input('name');

        // Check if already subscribed
        $existing = Newsletter::where('email', $email)->first();
        
        if ($existing) {
            if ($existing->status === 'active') {
                return response()->json([
                    'success' => false,
                    'message' => 'You are already subscribed to our newsletter.'
                ], 409);
            } else {
                // Resubscribe
                $existing->resubscribe();
                $newsletter = $existing;
            }
        } else {
            // New subscription
            $newsletter = Newsletter::create([
                'email' => $email,
                'name' => $name,
                'status' => 'active'
            ]);
        }

        // Send welcome email
        try {
            Mail::to($newsletter->email)->send(new NewsletterWelcome($newsletter));
        } catch (\Exception $e) {
            // Log error but don't fail the subscription
            \Log::error('Newsletter welcome email failed: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'Thank you for subscribing to our newsletter!'
        ]);
    }

    public function unsubscribe($token)
    {
        $newsletter = Newsletter::where('token', $token)->first();
        
        if (!$newsletter) {
            abort(404, 'Invalid unsubscribe link.');
        }

        if ($newsletter->status === 'unsubscribed') {
            return view('newsletter.unsubscribed', compact('newsletter'));
        }

        $newsletter->unsubscribe();

        // Send confirmation email
        try {
            Mail::to($newsletter->email)->send(new NewsletterUnsubscribe($newsletter));
        } catch (\Exception $e) {
            \Log::error('Newsletter unsubscribe email failed: ' . $e->getMessage());
        }

        return view('newsletter.unsubscribed', compact('newsletter'));
    }

    public function resubscribe($token)
    {
        $newsletter = Newsletter::where('token', $token)->first();
        
        if (!$newsletter) {
            abort(404, 'Invalid subscription link.');
        }

        if ($newsletter->status === 'active') {
            return redirect(get_base_path() ?: '/')->with('success', 'You are already subscribed to our newsletter.');
        }

        $newsletter->resubscribe();

        return redirect(get_base_path() ?: '/')->with('success', 'Welcome back! You have been resubscribed to our newsletter.');
    }
}