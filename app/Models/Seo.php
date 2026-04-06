<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seo extends Model
{
    protected $fillable = [
        'page_type',
        'page_id', 
        'title',
        'description',
        'keywords',
        'canonical_url',
        'og_title',
        'og_description', 
        'og_image',
        'twitter_title',
        'twitter_description',
        'twitter_image',
        'schema_markup',
        'custom_meta'
    ];

    protected $casts = [
        'custom_meta' => 'array',
        'schema_markup' => 'array'
    ];

    public function seoable()
    {
        return $this->morphTo();
    }

    public static function generateForPost(Post $post)
    {
        $description = $post->excerpt ?: \Str::limit(strip_tags($post->content), 160);
        $keywords = $post->tags->pluck('name')->join(', ');
        
        return [
            'title' => $post->meta_title ?: $post->title,
            'description' => $post->meta_description ?: $description,
            'keywords' => $keywords,
            'canonical_url' => route('post.show', $post->slug),
            'og_title' => $post->meta_title ?: $post->title,
            'og_description' => $post->meta_description ?: $description,
            'og_image' => $post->featured_image ? asset('storage/' . $post->featured_image) : null,
            'twitter_title' => $post->meta_title ?: $post->title,
            'twitter_description' => $post->meta_description ?: $description,
            'twitter_image' => $post->featured_image ? asset('storage/' . $post->featured_image) : null,
            'schema_markup' => [
                '@context' => 'https://schema.org',
                '@type' => 'Article',
                'headline' => $post->title,
                'description' => $description,
                'image' => $post->featured_image ? asset('storage/' . $post->featured_image) : null,
                'author' => [
                    '@type' => 'Person',
                    'name' => $post->user->name,
                    'url' => route('author', $post->user->id)
                ],
                'publisher' => [
                    '@type' => 'Organization',
                    'name' => config('app.name'),
                    'logo' => [
                        '@type' => 'ImageObject',
                        'url' => asset('images/logo.png')
                    ]
                ],
                'datePublished' => $post->published_at->toISOString(),
                'dateModified' => $post->updated_at->toISOString(),
                'mainEntityOfPage' => [
                    '@type' => 'WebPage',
                    '@id' => route('post.show', $post->slug)
                ]
            ]
        ];
    }
}