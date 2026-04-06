<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Page;
use Carbon\Carbon;

class SitemapController extends Controller
{
    public function index()
    {
        $sitemap = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
        $sitemap .= '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . PHP_EOL;
        
        // Main sitemap
        $sitemap .= $this->createSitemapIndexEntry(route('sitemap.main'), Carbon::now());
        
        // Posts sitemap
        $sitemap .= $this->createSitemapIndexEntry(route('sitemap.posts'), Carbon::now());
        
        // Categories sitemap
        $sitemap .= $this->createSitemapIndexEntry(route('sitemap.categories'), Carbon::now());
        
        // Tags sitemap
        $sitemap .= $this->createSitemapIndexEntry(route('sitemap.tags'), Carbon::now());
        
        $sitemap .= '</sitemapindex>';

        return response($sitemap)->header('Content-Type', 'application/xml');
    }

    public function main()
    {
        $sitemap = $this->createSitemapHeader();
        
        // Homepage
        $sitemap .= $this->createUrlEntry(url('/'), Carbon::now(), 'daily', '1.0');
        
        // Static pages
        $pages = [
            'about-me' => 'monthly',
            'about-us' => 'monthly', 
            'contact-us' => 'monthly',
            'privacy-policy' => 'yearly',
            'terms-conditions' => 'yearly'
        ];
        
        foreach ($pages as $page => $changefreq) {
            $sitemap .= $this->createUrlEntry(url($page), Carbon::now(), $changefreq, '0.8');
        }
        
        $sitemap .= '</urlset>';
        
        return response($sitemap)->header('Content-Type', 'application/xml');
    }

    public function posts()
    {
        $sitemap = $this->createSitemapHeader();
        
        $posts = Post::published()
            ->select('slug', 'updated_at', 'published_at')
            ->get();

        foreach ($posts as $post) {
            $lastmod = $post->updated_at->gt($post->published_at) ? $post->updated_at : $post->published_at;
            $sitemap .= $this->createUrlEntry(
                route('post.show', $post->slug),
                $lastmod,
                'weekly',
                '0.9'
            );
        }
        
        $sitemap .= '</urlset>';
        
        return response($sitemap)->header('Content-Type', 'application/xml');
    }

    public function categories()
    {
        $sitemap = $this->createSitemapHeader();
        
        $categories = Category::active()
            ->select('slug', 'updated_at')
            ->get();

        foreach ($categories as $category) {
            $sitemap .= $this->createUrlEntry(
                route('category.show', $category->slug),
                $category->updated_at,
                'weekly',
                '0.7'
            );
        }
        
        $sitemap .= '</urlset>';
        
        return response($sitemap)->header('Content-Type', 'application/xml');
    }

    public function tags()
    {
        $sitemap = $this->createSitemapHeader();
        
        $tags = Tag::select('slug', 'updated_at')->get();

        foreach ($tags as $tag) {
            $sitemap .= $this->createUrlEntry(
                route('tags.show', $tag->slug),
                $tag->updated_at,
                'weekly',
                '0.6'
            );
        }
        
        $sitemap .= '</urlset>';
        
        return response($sitemap)->header('Content-Type', 'application/xml');
    }

    public function robots()
    {
        $robots = "User-agent: *" . PHP_EOL;
        $robots .= "Allow: /" . PHP_EOL;
        $robots .= "Disallow: /admin/" . PHP_EOL;
        $robots .= "Disallow: /login" . PHP_EOL;
        $robots .= "Disallow: /register" . PHP_EOL;
        $robots .= PHP_EOL;
        $robots .= "Sitemap: " . route('sitemap.index') . PHP_EOL;

        return response($robots)->header('Content-Type', 'text/plain');
    }

    private function createSitemapHeader()
    {
        return '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL .
               '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . PHP_EOL;
    }

    private function createSitemapIndexEntry($loc, $lastmod)
    {
        return '<sitemap>' . PHP_EOL .
               '<loc>' . $loc . '</loc>' . PHP_EOL .
               '<lastmod>' . $lastmod->toISOString() . '</lastmod>' . PHP_EOL .
               '</sitemap>' . PHP_EOL;
    }

    private function createUrlEntry($loc, $lastmod, $changefreq, $priority)
    {
        return '<url>' . PHP_EOL .
               '<loc>' . htmlspecialchars($loc) . '</loc>' . PHP_EOL .
               '<lastmod>' . $lastmod->toISOString() . '</lastmod>' . PHP_EOL .
               '<changefreq>' . $changefreq . '</changefreq>' . PHP_EOL .
               '<priority>' . $priority . '</priority>' . PHP_EOL .
               '</url>' . PHP_EOL;
    }
}