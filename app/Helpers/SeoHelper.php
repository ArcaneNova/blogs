<?php

namespace App\Helpers;

use App\Models\Seo;
use App\Models\Setting;
use Illuminate\Support\Facades\Request;

class SeoHelper
{
    public static function generateMetaTags($pageType = 'home', $pageId = null, $customData = [])
    {
        $seo = Seo::where('page_type', $pageType)
                  ->where('page_id', $pageId)
                  ->first();

        $settings = Setting::whereIn('key', [
            'site_name', 
            'site_description', 
            'site_logo',
            'social_facebook',
            'social_twitter'
        ])->pluck('value', 'key');

        $defaults = [
            'title' => $settings['site_name'] ?? config('app.name'),
            'description' => $settings['site_description'] ?? 'A beautiful blog built with Laravel',
            'canonical_url' => Request::url(),
            'og_title' => $settings['site_name'] ?? config('app.name'),
            'og_description' => $settings['site_description'] ?? 'A beautiful blog built with Laravel',
            'og_image' => $settings['site_logo'] ? asset('storage/' . $settings['site_logo']) : asset('images/logo.png'),
            'og_url' => Request::url(),
            'twitter_card' => 'summary_large_image',
            'twitter_site' => $settings['social_twitter'] ?? '@blog'
        ];

        $data = array_merge($defaults, $customData);
        
        if ($seo) {
            $data = array_merge($data, array_filter([
                'title' => $seo->title,
                'description' => $seo->description,
                'keywords' => $seo->keywords,
                'canonical_url' => $seo->canonical_url,
                'og_title' => $seo->og_title,
                'og_description' => $seo->og_description,
                'og_image' => $seo->og_image,
                'twitter_title' => $seo->twitter_title,
                'twitter_description' => $seo->twitter_description,
                'twitter_image' => $seo->twitter_image
            ]));
        }

        return $data;
    }

    public static function generateBreadcrumbs($items = [])
    {
        $breadcrumbs = [
            [
                '@type' => 'ListItem',
                'position' => 1,
                'name' => 'Home',
                'item' => url('/')
            ]
        ];

        $position = 2;
        foreach ($items as $item) {
            $breadcrumbs[] = [
                '@type' => 'ListItem',
                'position' => $position++,
                'name' => $item['name'],
                'item' => isset($item['url']) ? $item['url'] : null
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $breadcrumbs
        ];
    }

    public static function generateSitemap()
    {
        // This will be used later for sitemap generation
        return [
            'posts' => \App\Models\Post::published()->get(['slug', 'updated_at']),
            'categories' => \App\Models\Category::active()->get(['slug', 'updated_at']),
            'tags' => \App\Models\Tag::get(['slug', 'updated_at']),
            'pages' => \App\Models\Page::active()->get(['slug', 'updated_at'])
        ];
    }
}