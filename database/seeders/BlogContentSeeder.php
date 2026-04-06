<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BlogContentSeeder extends Seeder
{
    public function run(): void
    {
        // Create categories
        $categories = [
            [
                'name' => 'Technology',
                'slug' => 'technology',
                'description' => 'Latest technology news and tutorials',
                'status' => 'active',
            ],
            [
                'name' => 'Design',
                'slug' => 'design',
                'description' => 'Web design and UI/UX articles',
                'status' => 'active',
            ],
            [
                'name' => 'Programming',
                'slug' => 'programming',
                'description' => 'Programming tutorials and tips',
                'status' => 'active',
            ],
            [
                'name' => 'Lifestyle',
                'slug' => 'lifestyle',
                'description' => 'Lifestyle and personal development',
                'status' => 'active',
            ],
        ];

        foreach ($categories as $categoryData) {
            Category::create($categoryData);
        }

        // Create tags
        $tags = [
            ['name' => 'Laravel', 'slug' => 'laravel'],
            ['name' => 'PHP', 'slug' => 'php'],
            ['name' => 'JavaScript', 'slug' => 'javascript'],
            ['name' => 'CSS', 'slug' => 'css'],
            ['name' => 'HTML', 'slug' => 'html'],
            ['name' => 'Tutorial', 'slug' => 'tutorial'],
            ['name' => 'Tips', 'slug' => 'tips'],
            ['name' => 'Review', 'slug' => 'review'],
        ];

        foreach ($tags as $tagData) {
            Tag::create($tagData);
        }

        // Get admin user
        $adminUser = User::where('email', 'admin@example.com')->first();

        // Create sample posts
        $posts = [
            [
                'title' => 'Getting Started with Laravel 11',
                'slug' => 'getting-started-with-laravel-11',
                'excerpt' => 'Learn how to build modern web applications with Laravel 11, the latest version of the popular PHP framework.',
                'content' => 'Laravel 11 brings exciting new features and improvements to the already powerful PHP framework. In this comprehensive guide, we\'ll explore the key features, installation process, and basic concepts that will help you get started with Laravel development.

Laravel has become the go-to framework for PHP developers due to its elegant syntax, robust features, and extensive ecosystem. Whether you\'re building a simple blog or a complex enterprise application, Laravel provides the tools and conventions you need.

Key features of Laravel 11:
- Improved performance and speed
- Enhanced security features
- Better database migrations
- Advanced routing capabilities
- Built-in authentication system

Setting up your development environment is the first step. Make sure you have PHP 8.1 or higher, Composer, and a database system like MySQL or PostgreSQL installed on your machine.',
                'status' => 'published',
                'is_featured' => true,
                'published_at' => now()->subDays(1),
                'meta_title' => 'Getting Started with Laravel 11 - Complete Guide',
                'meta_description' => 'Complete beginner guide to Laravel 11. Learn installation, basic concepts, and build your first Laravel application.',
                'user_id' => $adminUser->id,
                'category_id' => 1, // Technology
            ],
            [
                'title' => 'Modern CSS Grid Layout Techniques',
                'slug' => 'modern-css-grid-layout-techniques',
                'excerpt' => 'Master CSS Grid to create complex, responsive layouts with ease. Learn the fundamentals and advanced techniques.',
                'content' => 'CSS Grid has revolutionized how we approach layout design on the web. Unlike flexbox, which is primarily one-dimensional, CSS Grid is a two-dimensional layout system that gives you complete control over both rows and columns.

Understanding the Grid Container:
The grid container is the parent element that has display: grid applied to it. All direct children of this container become grid items automatically.

Grid Lines and Tracks:
Grid lines are the dividing lines that make up the structure of the grid. Grid tracks are the spaces between grid lines - essentially the rows and columns.

Practical Examples:
1. Basic Grid Setup
2. Responsive Design with Grid
3. Grid Areas and Named Lines
4. Combining Grid with Flexbox

CSS Grid is supported in all modern browsers and provides incredible flexibility for creating layouts that were previously difficult or impossible with older CSS techniques.',
                'status' => 'published',
                'is_featured' => false,
                'published_at' => now()->subDays(3),
                'meta_title' => 'CSS Grid Layout Techniques - Modern Web Design',
                'meta_description' => 'Learn modern CSS Grid layout techniques to create responsive, flexible web designs.',
                'user_id' => $adminUser->id,
                'category_id' => 2, // Design
            ],
            [
                'title' => 'JavaScript ES6+ Features You Should Know',
                'slug' => 'javascript-es6-features-you-should-know',
                'excerpt' => 'Explore the essential ES6+ features that every JavaScript developer should master in 2024.',
                'content' => 'JavaScript has evolved significantly with ES6 (ECMAScript 2015) and subsequent versions. These updates have introduced powerful features that make JavaScript more expressive, readable, and functional.

Essential ES6+ Features:

1. Arrow Functions
Arrow functions provide a more concise syntax for writing functions and automatically bind the this context.

2. Template Literals
Template literals allow for easier string interpolation and multi-line strings using backticks.

3. Destructuring Assignment
Extract values from arrays and objects in a clean, readable way.

4. Spread and Rest Operators
The spread operator (...) allows you to expand arrays and objects, while the rest operator collects multiple elements.

5. Promises and Async/Await
Handle asynchronous operations more elegantly than traditional callback patterns.

6. Classes
ES6 classes provide a more familiar syntax for creating objects and implementing inheritance.

7. Modules
Import and export functionality between JavaScript files.

These features are now widely supported and should be part of every JavaScript developer\'s toolkit.',
                'status' => 'published',
                'is_featured' => true,
                'published_at' => now()->subDays(2),
                'meta_title' => 'Essential JavaScript ES6+ Features - Developer Guide',
                'meta_description' => 'Master essential JavaScript ES6+ features including arrow functions, destructuring, promises, and more.',
                'user_id' => $adminUser->id,
                'category_id' => 3, // Programming
            ],
            [
                'title' => 'Building Responsive Web Applications',
                'slug' => 'building-responsive-web-applications',
                'excerpt' => 'Learn the principles and techniques for creating web applications that work seamlessly across all devices.',
                'content' => 'Responsive web design is no longer optional—it\'s essential. With the variety of devices and screen sizes available today, your web applications must provide an excellent user experience regardless of how they\'re accessed.

Core Principles of Responsive Design:

1. Mobile-First Approach
Start designing for the smallest screen size and progressively enhance for larger screens.

2. Flexible Grid Systems
Use relative units like percentages and fr units instead of fixed pixels.

3. Flexible Media
Images, videos, and other media should scale appropriately with their containers.

4. CSS Media Queries
Apply different styles based on screen size, resolution, and device capabilities.

5. Touch-Friendly Interfaces
Ensure buttons and interactive elements are appropriately sized for touch interaction.

Tools and Techniques:
- CSS Grid and Flexbox for layout
- Responsive images with srcset
- Viewport meta tag
- CSS custom properties for theming
- Progressive enhancement strategies

Testing across multiple devices and browsers is crucial for ensuring your responsive design works as intended.',
                'status' => 'published',
                'is_featured' => false,
                'published_at' => now()->subDays(4),
                'meta_title' => 'Building Responsive Web Applications - Complete Guide',
                'meta_description' => 'Learn how to build responsive web applications that work perfectly on all devices and screen sizes.',
                'user_id' => $adminUser->id,
                'category_id' => 2, // Design
            ],
            [
                'title' => 'Productivity Tips for Developers',
                'slug' => 'productivity-tips-for-developers',
                'excerpt' => 'Discover proven strategies to boost your productivity and maintain work-life balance as a developer.',
                'content' => 'Being productive as a developer isn\'t just about writing code faster—it\'s about working smarter, maintaining quality, and achieving a sustainable work-life balance.

Time Management Strategies:

1. The Pomodoro Technique
Work in focused 25-minute intervals followed by short breaks to maintain concentration and prevent burnout.

2. Time Blocking
Dedicate specific time blocks for different types of work: coding, meetings, learning, and planning.

3. Eliminate Distractions
Turn off unnecessary notifications, use website blockers, and create a focused work environment.

Code Productivity Tips:

1. Use Code Snippets and Templates
Create reusable code snippets for common patterns and boilerplate code.

2. Master Your IDE/Editor
Learn keyboard shortcuts, use extensions, and customize your development environment.

3. Automate Repetitive Tasks
Use build tools, scripts, and automation to handle repetitive tasks.

4. Follow Coding Standards
Consistent code style reduces mental overhead and makes collaboration easier.

Learning and Growth:

1. Continuous Learning
Dedicate time to learning new technologies and improving existing skills.

2. Document Your Learning
Keep notes, write blog posts, or create tutorials to reinforce your learning.

3. Engage with the Community
Participate in forums, attend meetups, and contribute to open source projects.

Remember, productivity is personal—experiment with different techniques to find what works best for you.',
                'status' => 'published',
                'is_featured' => false,
                'published_at' => now()->subDays(5),
                'meta_title' => 'Developer Productivity Tips - Work Smarter Guide',
                'meta_description' => 'Boost your productivity as a developer with proven strategies for time management and efficient coding.',
                'user_id' => $adminUser->id,
                'category_id' => 4, // Lifestyle
            ],
        ];

        foreach ($posts as $postData) {
            $post = Post::create($postData);
            
            // Attach random tags to posts
            $randomTags = Tag::inRandomOrder()->take(rand(2, 4))->pluck('id');
            $post->tags()->attach($randomTags);
        }
    }
}