<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function show($slug)
    {
        $post = Post::published()
            ->with(['user', 'category', 'tags'])
            ->where('slug', $slug)
            ->firstOrFail();
            
        // Get related posts
        $relatedPosts = Post::published()
            ->where('id', '!=', $post->id)
            ->where(function($query) use ($post) {
                $query->where('category_id', $post->category_id)
                    ->orWhereHas('tags', function($tagQuery) use ($post) {
                        $tagQuery->whereIn('tags.id', $post->tags->pluck('id'));
                    });
            })
            ->with(['user', 'category'])
            ->take(3)
            ->get();

        return view('post_details', compact('post', 'relatedPosts'));
    }
    
    public function trackView(Request $request)
    {
        $slug = $request->input('slug');
        
        if (!$slug) {
            return response()->json(['success' => false], 400);
        }
        
        $post = Post::where('slug', $slug)->first();
        
        if (!$post) {
            return response()->json(['success' => false], 404);
        }
        
        // Simple view tracking - in production you might want to use more sophisticated tracking
        // that prevents duplicate views from the same user/session
        $sessionKey = 'viewed_post_' . $post->id;
        
        if (!session()->has($sessionKey)) {
            $post->increment('views');
            session()->put($sessionKey, true);
        }
        
        return response()->json(['success' => true]);
    }
}