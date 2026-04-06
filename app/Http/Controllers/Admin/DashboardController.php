<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\User;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Newsletter;
use App\Models\Contact;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Basic stats
        $stats = [
            'total_posts' => Post::count(),
            'published_posts' => Post::published()->count(),
            'draft_posts' => Post::where('status', 'draft')->count(),
            'total_users' => User::count(),
            'total_categories' => Category::count(),
            'total_tags' => Tag::count(),
            'newsletter_subscribers' => Newsletter::active()->count(),
            'unread_contacts' => Contact::where('status', 'unread')->count(),
            'total_views' => Post::sum('views')
        ];

        // Recent activity
        $recentPosts = Post::with(['user', 'category'])
            ->latest()
            ->take(5)
            ->get();

        $recentContacts = Contact::latest()
            ->take(5)
            ->get();

        $recentSubscribers = Newsletter::latest('subscribed_at')
            ->take(5)
            ->get();

        // Analytics data for charts
        $postStats = $this->getPostStats();
        $viewStats = $this->getViewStats();
        $popularPosts = $this->getPopularPosts();
        $categoryStats = $this->getCategoryStats();

        return view('admin.dashboard', compact(
            'stats',
            'recentPosts', 
            'recentContacts', 
            'recentSubscribers',
            'postStats',
            'viewStats',
            'popularPosts',
            'categoryStats'
        ));
    }

    private function getPostStats()
    {
        $stats = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $stats[] = [
                'date' => $date->format('M j'),
                'posts' => Post::whereDate('created_at', $date)->count(),
                'published' => Post::published()->whereDate('published_at', $date)->count()
            ];
        }
        return $stats;
    }

    private function getViewStats()
    {
        return Post::select('title', 'views', 'slug')
            ->where('views', '>', 0)
            ->orderBy('views', 'desc')
            ->take(10)
            ->get()
            ->map(function ($post) {
                return [
                    'title' => \Str::limit($post->title, 30),
                    'views' => $post->views,
                    'url' => route('post.show', $post->slug)
                ];
            });
    }

    private function getPopularPosts()
    {
        return Post::published()
            ->with(['user', 'category'])
            ->orderBy('views', 'desc')
            ->take(5)
            ->get();
    }

    private function getCategoryStats()
    {
        return Category::withCount('posts')
            ->having('posts_count', '>', 0)
            ->orderBy('posts_count', 'desc')
            ->take(8)
            ->get()
            ->map(function ($category) {
                return [
                    'name' => $category->name,
                    'count' => $category->posts_count,
                    'percentage' => round(($category->posts_count / Post::count()) * 100, 1)
                ];
            });
    }
}