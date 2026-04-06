<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->get('q');

        if ($query) {
            $posts = Post::published()
                ->with(['user', 'category', 'tags'])
                ->where(function ($q) use ($query) {
                    $q->where('title', 'LIKE', "%{$query}%")
                      ->orWhere('content', 'LIKE', "%{$query}%")
                      ->orWhere('excerpt', 'LIKE', "%{$query}%")
                      ->orWhereHas('tags', function ($tagQuery) use ($query) {
                          $tagQuery->where('name', 'LIKE', "%{$query}%");
                      })
                      ->orWhereHas('category', function ($catQuery) use ($query) {
                          $catQuery->where('name', 'LIKE', "%{$query}%");
                      });
                })
                ->orderByRaw("
                    CASE 
                        WHEN title LIKE '{$query}%' THEN 1
                        WHEN title LIKE '%{$query}%' THEN 2
                        WHEN excerpt LIKE '%{$query}%' THEN 3
                        ELSE 4
                    END
                ")
                ->paginate(12);
        } else {
            // Return empty paginated result when no query
            $posts = Post::published()->where('id', '<', 0)->paginate(12);
        }

        // Append search query to pagination links
        if ($posts instanceof \Illuminate\Pagination\LengthAwarePaginator) {
            $posts->appends(['q' => $query]);
        }

        return view('search_result', compact('posts', 'query'));
    }

    public function suggestions(Request $request)
    {
        $query = $request->get('q');
        
        if (strlen($query) < 2) {
            return response()->json(['posts' => []]);
        }

        $posts = Post::published()
            ->select('title', 'slug', 'excerpt')
            ->where(function ($q) use ($query) {
                $q->where('title', 'LIKE', "%{$query}%")
                  ->orWhere('excerpt', 'LIKE', "%{$query}%");
            })
            ->orderByRaw("
                CASE 
                    WHEN title LIKE '{$query}%' THEN 1
                    WHEN title LIKE '%{$query}%' THEN 2
                    ELSE 3
                END
            ")
            ->limit(5)
            ->get()
            ->map(function ($post) {
                return [
                    'title' => $post->title,
                    'url' => route('post.show', $post->slug),
                    'excerpt' => \Str::limit(strip_tags($post->excerpt), 80)
                ];
            });

        return response()->json(['posts' => $posts]);
    }
}