<section class="section pb-0">
  <div class="container">
    <div class="row">
      @if(isset($featured_posts) && $featured_posts->count() > 0)
      <div class="col-lg-4 mb-5">
        <h2 class="h5 section-title">Featured Posts</h2>
        @php $featured = $featured_posts->first(); @endphp
        <article class="card">
          @if($featured->featured_image)
          <div class="post-slider slider-sm">
            <img src="{{ blog_asset('storage/' . $featured->featured_image) }}" class="card-img-top" alt="{{ $featured->title }}">
          </div>
          @endif
          
          <div class="card-body">
            <h3 class="h4 mb-3"><a class="post-title" href="{{ route('post.show', $featured->slug) }}">{{ $featured->title }}</a></h3>
            <ul class="card-meta list-inline">
              <li class="list-inline-item">
                <a href="#" class="card-meta-author">
                  @if($featured->user->avatar)
                    <img src="{{ blog_asset('storage/' . $featured->user->avatar) }}" alt="{{ $featured->user->name }}">
                  @else
                    <img src="{{blog_asset('images/john-doe.jpg')}}" alt="{{ $featured->user->name }}">
                  @endif
                  <span>{{ $featured->user->name }}</span>
                </a>
              </li>
              <li class="list-inline-item">
                <i class="ti-timer"></i>{{ $featured->reading_time ?? '3' }} Min To Read
              </li>
              <li class="list-inline-item">
                <i class="ti-calendar"></i>{{ $featured->published_at ? $featured->published_at->format('d M, Y') : $featured->created_at->format('d M, Y') }}
              </li>
              @if($featured->category)
              <li class="list-inline-item">
                <ul class="card-meta-tag list-inline">
                  <li class="list-inline-item"><a href="{{ route('category.show', $featured->category->slug) }}">{{ $featured->category->name }}</a></li>
                </ul>
              </li>
              @endif
            </ul>
            <p>{{ $featured->excerpt ?: Str::limit(strip_tags($featured->content), 100) }}</p>
            <a href="{{ route('post.show', $featured->slug) }}" class="btn btn-outline-primary">Read More</a>
          </div>
        </article>
      </div>
      @endif
      <div class="col-lg-4 mb-5">
        <h2 class="h5 section-title">Trending Posts</h2>
        
        @php
          $trending_posts = \App\Models\Post::with(['user', 'category'])
            ->published()
            ->latest('published_at')
            ->take(3)
            ->get();
        @endphp

        @foreach($trending_posts as $trending)
        <article class="card mb-4">
          <div class="card-body d-flex">
            <img class="card-img-sm" src="{{ $trending->featured_image ? blog_asset('storage/' . $trending->featured_image) : blog_asset('images/post/post-1.jpg') }}" alt="{{ $trending->title }}">
            <div class="ml-3">
              <h4><a href="{{ route('post.show', $trending->slug) }}" class="post-title">{{ Str::limit($trending->title, 40) }}</a></h4>
              <ul class="card-meta list-inline mb-0">
                <li class="list-inline-item mb-0">
                  <i class="ti-calendar"></i>{{ $trending->published_at ? $trending->published_at->format('d M, Y') : $trending->created_at->format('d M, Y') }}
                </li>
                <li class="list-inline-item mb-0">
                  <i class="ti-timer"></i>{{ $trending->reading_time ?? '2' }} Min To Read
                </li>
              </ul>
            </div>
          </div>
        </article>
        @endforeach
      </div>
      
      <div class="col-lg-4 mb-5">
        <h2 class="h5 section-title">Popular Post</h2>
        
        @php
          $popular_post = \App\Models\Post::with(['user', 'category', 'tags'])
            ->published()
            ->orderBy('views', 'desc')
            ->first();
        @endphp

        @if($popular_post)
        <article class="card">
          @if($popular_post->featured_image)
          <div class="post-slider slider-sm">
            <img src="{{ blog_asset('storage/' . $popular_post->featured_image) }}" class="card-img-top" alt="{{ $popular_post->title }}">
          </div>
          @endif
          <div class="card-body">
            <h3 class="h4 mb-3"><a class="post-title" href="{{ route('post.show', $popular_post->slug) }}">{{ $popular_post->title }}</a></h3>
            <ul class="card-meta list-inline">
              <li class="list-inline-item">
                <a href="{{ route('author', $popular_post->user->id) }}" class="card-meta-author">
                  @if($popular_post->user->avatar)
                    <img src="{{ blog_asset('storage/' . $popular_post->user->avatar) }}" alt="{{ $popular_post->user->name }}">
                  @else
                    <img src="{{blog_asset('images/author.jpg')}}" alt="{{ $popular_post->user->name }}">
                  @endif
                  <span>{{ $popular_post->user->name }}</span>
                </a>
              </li>
              <li class="list-inline-item">
                <i class="ti-timer"></i>{{ $popular_post->reading_time ?? '3' }} Min To Read
              </li>
              <li class="list-inline-item">
                <i class="ti-calendar"></i>{{ $popular_post->published_at ? $popular_post->published_at->format('d M, Y') : $popular_post->created_at->format('d M, Y') }}
              </li>
              @if($popular_post->tags->count() > 0)
              <li class="list-inline-item">
                <ul class="card-meta-tag list-inline">
                  @foreach($popular_post->tags->take(3) as $tag)
                    <li class="list-inline-item"><a href="{{ route('tags.show', $tag->slug) }}">{{ $tag->name }}</a></li>
                  @endforeach
                </ul>
              </li>
              @endif
            </ul>
            <p>{{ $popular_post->excerpt ?: Str::limit(strip_tags($popular_post->content), 100) }}</p>
            <a href="{{ route('post.show', $popular_post->slug) }}" class="btn btn-outline-primary">Read More</a>
          </div>
        </article>
        @endif
      </div>
      <div class="col-12">
        <div class="border-bottom border-default"></div>
      </div>
    </div>
  </div>
</section>