<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Post;

class PagesController extends Controller
{
    
    public function about_me()
    {
        return view('about_me'); 
    }
     public function about_us()
    {
        return view('about_us'); 
    }

     public function contact_us()
    {
        return view('contact_us'); 
    }

    public function author(User $user)
    {
        $posts = Post::with(['category', 'tags'])
            ->where('user_id', $user->id)
            ->published()
            ->latest('published_at')
            ->paginate(9);

        return view('author_single', compact('user', 'posts')); 
    }
    public function author_single()
    {
        return view('author_single'); 
    }
    public function advertise()
    {
        return view('advertise'); 
    }
    public function post_details()
    {
        return view('post_details'); 
    }
    public function post_elements()
    {
        return view('post_elements'); 
    }
    public function tags()
    {
        $tags = \App\Models\Tag::withCount('posts')
            ->having('posts_count', '>', 0)
            ->orderBy('posts_count', 'desc')
            ->paginate(20);

        return view('tags', compact('tags')); 
    }
    public function search_result()
    {
        return view('search_result'); 
    }

     public function search_not_found()
    {
        return view('search_not_found'); 
    }
     public function privacy_policy()
    {
        return view('privacy_policy'); 
    }
     public function terms_conditions()
    {
        return view('terms_conditions'); 
    }
     public function shop()
    {
        return view('shop'); 
    }
   
}
