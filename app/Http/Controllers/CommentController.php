<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\RateLimiter;

class CommentController extends Controller
{
    public function store(Request $request, Post $post)
    {
        // Rate limiting - 5 comments per minute per IP
        $key = 'comments:' . $request->ip();
        
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            return response()->json([
                'success' => false,
                'message' => "Too many comments. Please wait {$seconds} seconds before commenting again."
            ], 429);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|min:2',
            'email' => 'required|email|max:255',
            'website' => 'nullable|url|max:255',
            'content' => 'required|string|min:10|max:1000',
            'parent_id' => 'nullable|exists:comments,id',
            'g-recaptcha-response' => 'nullable|string', // For reCAPTCHA if implemented
        ], [
            'name.required' => 'Please enter your name.',
            'name.min' => 'Name must be at least 2 characters long.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'content.required' => 'Please enter your comment.',
            'content.min' => 'Comment must be at least 10 characters long.',
            'content.max' => 'Comment cannot exceed 1000 characters.',
            'website.url' => 'Please enter a valid website URL.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors()
            ], 422);
        }

        // Calculate spam score
        $spamScore = Comment::calculateSpamScore($request->all());
        
        // Auto-reject if spam score is too high
        if ($spamScore >= 70) {
            RateLimiter::hit($key, 300); // Block for 5 minutes
            return response()->json([
                'success' => false,
                'message' => 'Your comment appears to be spam and has been rejected.'
            ], 403);
        }

        // Create comment
        $comment = Comment::create([
            'post_id' => $post->id,
            'user_id' => auth()->id(),
            'parent_id' => $request->input('parent_id'),
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'website' => $request->input('website'),
            'content' => strip_tags($request->input('content')),
            'status' => $spamScore >= 30 ? 'pending' : 'approved', // Auto-approve low-risk comments
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'spam_score' => $spamScore,
            'approved_at' => $spamScore < 30 ? now() : null
        ]);

        RateLimiter::hit($key);

        // Load relationships for response
        $comment->load(['user', 'replies']);

        $message = $comment->status === 'approved' 
            ? 'Your comment has been posted successfully!' 
            : 'Your comment has been submitted and is awaiting moderation.';

        return response()->json([
            'success' => true,
            'message' => $message,
            'comment' => $comment,
            'html' => view('partials.comment-item', compact('comment'))->render()
        ]);
    }

    public function destroy(Comment $comment)
    {
        // Only allow deletion by comment author or admin
        if (!auth()->check() || (auth()->id() !== $comment->user_id && !auth()->user()->isAdmin())) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to delete this comment.'
            ], 403);
        }

        $comment->delete();

        return response()->json([
            'success' => true,
            'message' => 'Comment deleted successfully.'
        ]);
    }

    public function approve(Comment $comment)
    {
        // Only admins can approve comments
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to approve comments.'
            ], 403);
        }

        $comment->approve();

        return response()->json([
            'success' => true,
            'message' => 'Comment approved successfully.'
        ]);
    }

    public function markAsSpam(Comment $comment)
    {
        // Only admins can mark as spam
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to mark comments as spam.'
            ], 403);
        }

        $comment->markAsSpam();

        return response()->json([
            'success' => true,
            'message' => 'Comment marked as spam.'
        ]);
    }
}