<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index($layout = 'full', $sidebar = null)
    {
        $posts = Post::with(['user', 'category', 'tags'])
            ->published()
            ->latest('published_at')
            ->paginate(9);

        $featured_posts = Post::with(['user', 'category'])
            ->published()
            ->featured()
            ->take(3)
            ->get();

        $categories = Category::active()
            ->withCount('posts')
            ->take(10)
            ->get();

        // Determine view based on layout and sidebar
        $view = match(true) {
            $layout === 'grid' && $sidebar === 'left' => 'index-grid-left',
            $layout === 'grid' && $sidebar === 'right' => 'index-grid-right',
            $layout === 'list' && $sidebar === 'left' => 'index-list-left',
            $layout === 'list' && $sidebar === 'right' => 'index-list-right',
            $layout === 'full' && $sidebar === 'left' => 'index-full-left',
            $layout === 'full' && $sidebar === 'right' => 'index-full-right',
            $layout === 'grid' => 'index-grid',
            $layout === 'list' => 'index-list',
            $layout === 'full' => 'index-full',
            default => 'welcome'
        };

        return view($view, compact('posts', 'featured_posts', 'categories'));
    }

    public function grid()
    {
        return $this->index('grid');
    }

    public function gridLeft()
    {
        return $this->index('grid', 'left');
    }

    public function gridRight()
    {
        return $this->index('grid', 'right');
    }

    public function list()
    {
        return $this->index('list');
    }

    public function listLeft()
    {
        return $this->index('list', 'left');
    }

    public function listRight()
    {
        return $this->index('list', 'right');
    }

    public function full()
    {
        return $this->index('full');
    }

    public function fullLeft()
    {
        return $this->index('full', 'left');
    }

    public function fullRight()
    {
        return $this->index('full', 'right');
    }

    public function show(Post $post)
    {
        if ($post->status !== 'published') {
            abort(404);
        }

        $related_posts = Post::with(['user', 'category'])
            ->published()
            ->where('id', '!=', $post->id)
            ->where('category_id', $post->category_id)
            ->take(3)
            ->get();

        return view('post', compact('post', 'related_posts'));
    }

    public function category(Category $category)
    {
        $posts = Post::with(['user', 'category'])
            ->published()
            ->where('category_id', $category->id)
            ->latest('published_at')
            ->paginate(9);

        return view('category', compact('category', 'posts'));
    }

    public function tag(Tag $tag)
    {
        $posts = $tag->posts()
            ->with(['user', 'category'])
            ->published()
            ->latest('published_at')
            ->paginate(9);

        return view('tag', compact('tag', 'posts'));
    }

    public function search(Request $request)
    {
        $query = $request->get('q');
        
        if (empty($query)) {
            return view('search_not_found', ['query' => $query]);
        }

        $posts = Post::with(['user', 'category'])
            ->published()
            ->where(function($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                  ->orWhere('content', 'like', "%{$query}%")
                  ->orWhere('excerpt', 'like', "%{$query}%");
            })
            ->latest('published_at')
            ->paginate(9);

        if ($posts->count() > 0) {
            return view('search_result', compact('posts', 'query'));
        } else {
            return view('search_not_found', compact('query'));
        }
    }
}