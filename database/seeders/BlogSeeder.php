<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Post;
use App\Models\Setting;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        // Get existing admin or create new one
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => bcrypt('admin123'),
                'role' => 'admin',
                'email_verified_at' => now(),
                'bio' => 'Administrator of this blog',
                'description' => 'I manage this blog and ensure everything runs smoothly.',
            ]
        );

        // Get existing author or create new one
        $author = User::firstOrCreate(
            ['email' => 'author@example.com'],
            [
                'name' => 'John Doe',
                'password' => bcrypt('password'),
                'role' => 'author',
                'email_verified_at' => now(),
                'bio' => 'Content Writer & Blogger',
                'description' => 'I love writing about technology, travel, and life experiences.',
            ]
        );

        // Create categories
        $techCategory = Category::firstOrCreate(
            ['slug' => 'technology'],
            [
                'name' => 'Technology',
                'description' => 'Latest technology trends and news',
                'status' => 'active',
            ]
        );

        $travelCategory = Category::firstOrCreate(
            ['slug' => 'travel'],
            [
                'name' => 'Travel',
                'description' => 'Travel experiences and guides',
                'status' => 'active',
            ]
        );

        $lifestyleCategory = Category::firstOrCreate(
            ['slug' => 'lifestyle'],
            [
                'name' => 'Lifestyle',
                'description' => 'Lifestyle tips and advice',
                'status' => 'active',
            ]
        );

        // Create tags
        $tags = [];
        $tagNames = ['Programming', 'Web Development', 'Laravel', 'PHP', 'Travel Tips', 'Adventure', 'Health', 'Fitness', 'Food', 'Recipe'];
        
        foreach ($tagNames as $tagName) {
            $slug = strtolower(str_replace(' ', '-', $tagName));
            $tags[] = Tag::firstOrCreate(
                ['slug' => $slug],
                [
                    'name' => $tagName,
                    'description' => "Posts related to {$tagName}",
                ]
            );
        }

        // Create sample posts
        $posts = [
            [
                'title' => 'Getting Started with Laravel 10',
                'content' => 'Laravel is a fantastic PHP framework that makes web development enjoyable and creative. In this comprehensive guide, we\'ll explore the key features of Laravel 10 and how you can get started with building amazing web applications.\n\nLaravel provides elegant syntax, powerful tools, and a rich ecosystem that helps developers build robust applications quickly. From Eloquent ORM to Artisan CLI, Laravel has everything you need.\n\nWhether you\'re a beginner or an experienced developer, this guide will help you understand Laravel\'s core concepts and best practices.',
                'excerpt' => 'Learn how to get started with Laravel 10, the popular PHP framework for web development.',
                'category_id' => $techCategory->id,
                'user_id' => $author->id,
                'tags' => ['Programming', 'Web Development', 'Laravel', 'PHP'],
            ],
            [
                'title' => 'Best Travel Destinations for 2024',
                'content' => 'Planning your next vacation? Here are the top travel destinations that should be on your bucket list for 2024. From exotic beaches to mountain adventures, we\'ve got you covered.\n\nExplore hidden gems, discover local cultures, and create unforgettable memories. Each destination offers unique experiences that will enrich your perspective and create lasting memories.\n\nDon\'t just travel - immerse yourself in the local culture, try new foods, and meet amazing people along the way.',
                'excerpt' => 'Discover the most amazing travel destinations to visit in 2024 for your perfect vacation.',
                'category_id' => $travelCategory->id,
                'user_id' => $author->id,
                'tags' => ['Travel Tips', 'Adventure'],
            ],
            [
                'title' => 'Healthy Lifestyle Tips for Busy Professionals',
                'content' => 'Maintaining a healthy lifestyle while managing a busy professional life can be challenging. Here are practical tips to help you stay healthy and productive.\n\nFrom quick workout routines to meal prep strategies, we\'ll cover everything you need to know to maintain your health without compromising your career.\n\nRemember, small consistent changes can lead to significant improvements in your overall well-being.',
                'excerpt' => 'Practical health and lifestyle tips for busy professionals who want to stay fit and healthy.',
                'category_id' => $lifestyleCategory->id,
                'user_id' => $admin->id,
                'tags' => ['Health', 'Fitness', 'Lifestyle'],
            ],
            [
                'title' => '10 Amazing Recipes You Must Try',
                'content' => 'Cooking is an art that brings people together. Here are 10 amazing recipes that will impress your family and friends.\n\nFrom appetizers to desserts, these recipes are carefully selected to provide variety and flavor. Each recipe comes with step-by-step instructions and helpful tips.\n\nWhether you\'re a beginner cook or an experienced chef, these recipes will add excitement to your kitchen adventures.',
                'excerpt' => 'Discover 10 delicious recipes that will transform your cooking and impress your guests.',
                'category_id' => $lifestyleCategory->id,
                'user_id' => $author->id,
                'tags' => ['Food', 'Recipe'],
            ],
            [
                'title' => 'The Future of Web Development',
                'content' => 'Web development is constantly evolving. Let\'s explore the trends and technologies that will shape the future of web development.\n\nFrom AI integration to progressive web apps, the landscape is changing rapidly. Developers need to stay updated with the latest technologies and best practices.\n\nUnderstanding these trends will help you make informed decisions about your technology stack and career path.',
                'excerpt' => 'Explore the emerging trends and technologies shaping the future of web development.',
                'category_id' => $techCategory->id,
                'user_id' => $admin->id,
                'tags' => ['Programming', 'Web Development'],
                'is_featured' => true,
            ],
        ];

        foreach ($posts as $postData) {
            $tagNames = $postData['tags'];
            unset($postData['tags']);
            
            $slug = strtolower(str_replace(' ', '-', $postData['title']));
            
            $post = Post::firstOrCreate(
                ['slug' => $slug],
                array_merge($postData, [
                    'status' => 'published',
                    'published_at' => now()->subDays(rand(1, 30)),
                    'is_featured' => $postData['is_featured'] ?? false,
                    'views' => rand(10, 1000),
                    'reading_time' => rand(2, 10),
                ])
            );

            // Attach tags if post was just created
            if ($post->wasRecentlyCreated) {
                $postTags = Tag::whereIn('name', $tagNames)->get();
                $post->tags()->attach($postTags);
            }
        }

        // Create basic settings
        $settings = [
            'site_name' => 'Laravel Blog',
            'site_description' => 'A beautiful blog built with Laravel',
            'site_logo' => 'images/logo.png',
            'mail_from_name' => 'Laravel Blog',
            'mail_from_address' => 'noreply@example.com',
            'site_author_name' => 'Alex Johnson',
            'site_author_bio' => 'Welcome to my blog! I share insights about technology, creativity, and life experiences. Join me on this journey of discovery and learning.',
            'site_author_image' => 'images/author.jpg',
            'social_facebook' => 'https://facebook.com/example',
            'social_twitter' => 'https://twitter.com/example',
            'social_linkedin' => 'https://linkedin.com/in/example',
            'social_github' => 'https://github.com/example',
            'social_youtube' => 'https://youtube.com/channel/example',
            'promotion_title' => 'Create Stunning Website!!',
            'promotion_description' => 'Transform your ideas into beautiful, functional websites. Start your journey with our premium templates and tools.',
            'promotion_image' => 'images/promotion.jpg',
            'promotion_link' => '#',
        ];

        foreach ($settings as $key => $value) {
            Setting::firstOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
    }
}