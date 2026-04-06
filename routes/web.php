<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\ContactController as AdminContactController;
use App\Http\Controllers\Admin\SettingsController as AdminSettingsController;

Route::get('/', [BlogController::class, 'index'])->name('home');
Route::get('/grid', [BlogController::class, 'grid'])->name('blog.grid');
Route::get('/grid-left', [BlogController::class, 'gridLeft'])->name('blog.grid.left');
Route::get('/grid-right', [BlogController::class, 'gridRight'])->name('blog.grid.right');
Route::get('/list', [BlogController::class, 'list'])->name('blog.list');
Route::get('/list-left', [BlogController::class, 'listLeft'])->name('blog.list.left');
Route::get('/list-right', [BlogController::class, 'listRight'])->name('blog.list.right');
Route::get('/full', [BlogController::class, 'full'])->name('blog.full');
Route::get('/full-left', [BlogController::class, 'fullLeft'])->name('blog.full.left');
Route::get('/full-right', [BlogController::class, 'fullRight'])->name('blog.full.right');
// Static pages (must be before dynamic routes to prevent conflicts)
Route::get('/about-me', [PagesController::class, 'about_me']);
Route::get('/about-us', [PagesController::class, 'about_us']);
Route::get('/contact-us', [ContactController::class, 'show'])->name('contact.show');
Route::post('/contact-us', [ContactController::class, 'store'])->name('contact.store');

Route::get('/author', [PagesController::class, 'author']);
Route::get('/author-single', [PagesController::class, 'author_single']);
Route::get('/advertise', [PagesController::class, 'advertise']);
Route::get('/post-details', [PagesController::class, 'post_details']);
Route::get('/post-elements', [PagesController::class, 'post_elements']);
Route::get('/tags', [PagesController::class, 'tags']);
Route::get('/search-result', [PagesController::class, 'search_result']);
Route::get('/search-not-found', [PagesController::class, 'search_not_found']);
Route::get('/privacy-policy', [PagesController::class, 'privacy_policy']);
Route::get('/terms-conditions', [PagesController::class, 'terms_conditions']);
Route::get('/shop', [PagesController::class, 'shop']);

// Dynamic routes (must be after static routes)
Route::get('/post/{post:slug}', [BlogController::class, 'show'])->name('post.show');
Route::get('/category/{category:slug}', [BlogController::class, 'category'])->name('category.show');
Route::get('/tag/{tag:slug}', [BlogController::class, 'tag'])->name('tags.show');
Route::get('/author/{user}', [PagesController::class, 'author'])->name('author');

require __DIR__.'/auth.php';

Route::middleware(['auth'])->group(function () {
    Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
        // Redirect /admin to /admin/dashboard
        Route::get('/', function () {
            return redirect()->route('admin.dashboard');
        });
        
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
        
        Route::resource('posts', AdminPostController::class);
        Route::resource('categories', AdminCategoryController::class);
        Route::resource('tags', \App\Http\Controllers\Admin\TagController::class);
        Route::resource('pages', \App\Http\Controllers\Admin\PageController::class);
        Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
        Route::resource('contacts', AdminContactController::class)->only(['index', 'show', 'destroy']);
        
        // Menu management routes
        Route::resource('menus', \App\Http\Controllers\Admin\MenuController::class);
        Route::resource('menu-items', \App\Http\Controllers\Admin\MenuItemController::class);
        Route::post('menu-items/update-order', [\App\Http\Controllers\Admin\MenuItemController::class, 'updateOrder'])->name('menu-items.update-order');
        
        Route::get('/settings', [AdminSettingsController::class, 'index'])->name('settings.index');
        Route::put('/settings', [AdminSettingsController::class, 'update'])->name('settings.update');
        Route::get('/settings/mail', [AdminSettingsController::class, 'mail'])->name('settings.mail');
        Route::put('/settings/mail', [AdminSettingsController::class, 'updateMail'])->name('settings.mail.update');
    });
});

// SEO Routes
Route::get('sitemap.xml', [\App\Http\Controllers\SitemapController::class, 'index'])->name('sitemap.index');
Route::get('sitemap/main.xml', [\App\Http\Controllers\SitemapController::class, 'main'])->name('sitemap.main');
Route::get('sitemap/posts.xml', [\App\Http\Controllers\SitemapController::class, 'posts'])->name('sitemap.posts');
Route::get('sitemap/categories.xml', [\App\Http\Controllers\SitemapController::class, 'categories'])->name('sitemap.categories');
Route::get('sitemap/tags.xml', [\App\Http\Controllers\SitemapController::class, 'tags'])->name('sitemap.tags');
Route::get('robots.txt', [\App\Http\Controllers\SitemapController::class, 'robots'])->name('robots');

// Newsletter Routes
Route::post('newsletter/subscribe', [\App\Http\Controllers\NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');
Route::get('newsletter/unsubscribe/{token}', [\App\Http\Controllers\NewsletterController::class, 'unsubscribe'])->name('newsletter.unsubscribe');
Route::get('newsletter/resubscribe/{token}', [\App\Http\Controllers\NewsletterController::class, 'resubscribe'])->name('newsletter.resubscribe');

// Search Routes
Route::get('search', [\App\Http\Controllers\SearchController::class, 'index'])->name('search');
Route::get('search/suggestions', [\App\Http\Controllers\SearchController::class, 'suggestions'])->name('search.suggestions');

// Post View Tracking
Route::post('post/track-view', [\App\Http\Controllers\PostController::class, 'trackView'])->name('post.track-view');

// Comment Routes
Route::post('posts/{post}/comments', [\App\Http\Controllers\CommentController::class, 'store'])->name('comments.store');
Route::delete('comments/{comment}', [\App\Http\Controllers\CommentController::class, 'destroy'])->name('comments.destroy');
Route::post('comments/{comment}/approve', [\App\Http\Controllers\CommentController::class, 'approve'])->name('comments.approve');
Route::post('comments/{comment}/spam', [\App\Http\Controllers\CommentController::class, 'markAsSpam'])->name('comments.spam');
