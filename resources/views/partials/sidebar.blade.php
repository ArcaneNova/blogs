<aside class="sidebar">
  <!-- Search -->
  <div class="widget">
    <h4 class="widget-title"><span>Search</span></h4>
    <form action="{{ route('search') }}" class="widget-search" method="GET">
      <input class="mb-3" id="search-query" name="q" type="search" placeholder="Type &amp; Hit Enter..." value="{{ request('q') }}">
      <i class="ti-search"></i>
      <button type="submit" class="btn btn-primary btn-block">Search</button>
    </form>
  </div>

  <!-- About me -->
  <div class="widget widget-about">
    @php
      $about_settings = \App\Models\Setting::whereIn('key', ['site_author_name', 'site_author_bio', 'site_author_image', 'social_facebook', 'social_twitter', 'social_linkedin', 'social_github', 'social_youtube'])->pluck('value', 'key')->toArray();
    @endphp
    
    <h4 class="widget-title">Hi, I am {{ $about_settings['site_author_name'] ?? 'Alex' }}!</h4>
    <img class="img-fluid" src="{{ !empty($about_settings['site_author_image']) ? blog_asset('storage/' . $about_settings['site_author_image']) : blog_asset('images/author.jpg') }}" alt="Author">
    <p>{{ $about_settings['site_author_bio'] ?? 'Welcome to my blog! I share insights about technology, creativity, and life experiences. Join me on this journey of discovery and learning.' }}</p>
    <ul class="list-inline social-links mb-3">
      @if(!empty($about_settings['social_facebook']))
        <li class="list-inline-item"><a href="{{ $about_settings['social_facebook'] }}"><i class="ti-facebook"></i></a></li>
      @endif
      @if(!empty($about_settings['social_twitter']))
        <li class="list-inline-item"><a href="{{ $about_settings['social_twitter'] }}"><i class="ti-twitter-alt"></i></a></li>
      @endif
      @if(!empty($about_settings['social_linkedin']))
        <li class="list-inline-item"><a href="{{ $about_settings['social_linkedin'] }}"><i class="ti-linkedin"></i></a></li>
      @endif
      @if(!empty($about_settings['social_github']))
        <li class="list-inline-item"><a href="{{ $about_settings['social_github'] }}"><i class="ti-github"></i></a></li>
      @endif
      @if(!empty($about_settings['social_youtube']))
        <li class="list-inline-item"><a href="{{ $about_settings['social_youtube'] }}"><i class="ti-youtube"></i></a></li>
      @endif
    </ul>
    <a href="{{ url('about-me') }}" class="btn btn-primary mb-2">About me</a>
  </div>
  
  <!-- Promotion -->
  @php
    $promotion_settings = \App\Models\Setting::whereIn('key', ['promotion_title', 'promotion_description', 'promotion_image', 'promotion_link'])->pluck('value', 'key')->toArray();
  @endphp
  
  @if(!empty($promotion_settings['promotion_title']) || !empty($promotion_settings['promotion_image']))
  <div class="promotion">
    <img src="{{ $promotion_settings['promotion_image'] ? blog_asset('storage/' . $promotion_settings['promotion_image']) : blog_asset('images/promotion.jpg') }}" class="img-fluid w-100" alt="Promotion">
    <div class="promotion-content">
      <h5 class="text-white mb-3">{{ $promotion_settings['promotion_title'] ?? 'Create Stunning Website!!' }}</h5>
      <p class="text-white mb-4">{{ $promotion_settings['promotion_description'] ?? 'Transform your ideas into beautiful, functional websites. Start your journey with our premium templates and tools.' }}</p>
      <a href="{{ $promotion_settings['promotion_link'] ?? '#' }}" class="btn btn-primary">Get Started</a>
    </div>
  </div>
  @endif

  <!-- Authors -->
  <div class="widget widget-author">
    <h4 class="widget-title">Authors</h4>
    @php
      $authors = \App\Models\User::whereHas('posts', function($query) {
        $query->where('status', 'published');
      })->withCount('posts')->take(3)->get();
    @endphp
    
    @foreach($authors as $author)
      <div class="media align-items-center">
        <div class="mr-3">
          <img class="widget-author-image" src="{{ $author->avatar ? blog_asset('storage/' . $author->avatar) : blog_asset('images/author.jpg') }}" alt="{{ $author->name }}">
        </div>
        <div class="media-body">
          <h5 class="mb-1"><a class="post-title" href="{{ route('author', $author->id) }}">{{ $author->name }}</a></h5>
          <span>{{ $author->posts_count }} {{ Str::plural('post', $author->posts_count) }}</span>
        </div>
      </div>
    @endforeach
  </div>

  <!-- Newsletter -->
  <div class="widget">
    <h4 class="widget-title"><span>Never Miss A News</span></h4>
    <form id="newsletter-form" class="widget-search">
      @csrf
      <div id="newsletter-message" class="alert" style="display: none;"></div>
      <input class="mb-3" name="email" type="email" placeholder="Your Email Address" required>
      <input class="mb-3" name="name" type="text" placeholder="Your Name (Optional)">
      <i class="ti-email"></i>
      <button type="submit" class="btn btn-primary btn-block">
        <span class="btn-text">Subscribe now</span>
        <span class="btn-loading" style="display: none;">
          <i class="ti-reload"></i> Subscribing...
        </span>
      </button>
    </form>
  </div>

  <!-- Categories -->
  <div class="widget widget-categories">
    <h4 class="widget-title"><span>Categories</span></h4>
    <ul class="list-unstyled widget-list">
      @php
        $categories = \App\Models\Category::active()->withCount('posts')->orderBy('posts_count', 'desc')->take(10)->get();
      @endphp
      
      @foreach($categories as $category)
        <li><a href="{{ route('category.show', $category->slug) }}" class="d-flex">{{ $category->name }} <small class="ml-auto">({{ $category->posts_count }})</small></a></li>
      @endforeach
    </ul>
  </div>

  <!-- Tags -->
  <div class="widget">
    <h4 class="widget-title"><span>Tags</span></h4>
    <ul class="list-inline widget-list-inline widget-card">
      @php
        $tags = \App\Models\Tag::withCount('posts')->having('posts_count', '>', 0)->orderBy('posts_count', 'desc')->take(15)->get();
      @endphp
      
      @foreach($tags as $tag)
        <li class="list-inline-item"><a href="{{ route('tags.show', $tag->slug) }}">{{ $tag->name }}</a></li>
      @endforeach
    </ul>
  </div>

  <!-- Recent Posts -->
  <div class="widget">
    <h4 class="widget-title">Recent Post</h4>
    
    @php
      $recent_posts = \App\Models\Post::with('user')->published()->latest('published_at')->take(3)->get();
    @endphp

    @foreach($recent_posts as $post)
      <article class="widget-card">
        <div class="d-flex">
          <img class="card-img-sm" src="{{ $post->featured_image ? blog_asset('storage/' . $post->featured_image) : blog_asset('images/post/post-1.jpg') }}" alt="{{ $post->title }}">
          <div class="ml-3">
            <h5><a class="post-title" href="{{ route('post.show', $post->slug) }}">{{ Str::limit($post->title, 50) }}</a></h5>
            <ul class="card-meta list-inline mb-0">
              <li class="list-inline-item mb-0">
                <i class="ti-calendar"></i>{{ $post->published_at->format('M d, Y') }}
              </li>
            </ul>
          </div>
        </div>
      </article>
    @endforeach
  </div>

  <!-- Social Links -->
  <div class="widget">
    <h4 class="widget-title"><span>Social Links</span></h4>
    <ul class="list-inline widget-social">
      @if(!empty($about_settings['social_facebook']))
        <li class="list-inline-item"><a href="{{ $about_settings['social_facebook'] }}"><i class="ti-facebook"></i></a></li>
      @endif
      @if(!empty($about_settings['social_twitter']))
        <li class="list-inline-item"><a href="{{ $about_settings['social_twitter'] }}"><i class="ti-twitter-alt"></i></a></li>
      @endif
      @if(!empty($about_settings['social_linkedin']))
        <li class="list-inline-item"><a href="{{ $about_settings['social_linkedin'] }}"><i class="ti-linkedin"></i></a></li>
      @endif
      @if(!empty($about_settings['social_github']))
        <li class="list-inline-item"><a href="{{ $about_settings['social_github'] }}"><i class="ti-github"></i></a></li>
      @endif
      @if(!empty($about_settings['social_youtube']))
        <li class="list-inline-item"><a href="{{ $about_settings['social_youtube'] }}"><i class="ti-youtube"></i></a></li>
      @endif
    </ul>
  </div>
</aside>