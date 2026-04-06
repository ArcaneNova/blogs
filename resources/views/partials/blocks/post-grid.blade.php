<div class="col-12 mb-5 mb-lg-0">
  <h2 class="h5 section-title">Recent Posts</h2>
  <div class="row">
    @php
      $posts = $posts ?? \App\Models\Post::published()->with(['user', 'category', 'tags'])->latest('published_at')->take(6)->get();
    @endphp
    @forelse($posts as $post)
    <div class="col-lg-4 col-sm-6 mb-4">
      <article class="card">
        @if($post->featured_image)
        <div class="post-slider slider-sm">
          <img src="{{ blog_asset('storage/' . $post->featured_image) }}" class="card-img-top" alt="{{ $post->title }}">
        </div>
        @else
        <div class="post-slider slider-sm">
          <img src="{{ blog_asset('images/post/post-' . (($loop->index % 7) + 1) . '.jpg') }}" class="card-img-top" alt="{{ $post->title }}">
        </div>
        @endif
        <div class="card-body">
          <h3 class="h4 mb-3">
            <a class="post-title" href="{{ route('post.show', $post->slug) }}">{{ $post->title }}</a>
          </h3>
          <ul class="card-meta list-inline">
            <li class="list-inline-item">
              <a href="{{ route('author', $post->user->id) }}" class="card-meta-author">
                @if($post->user->avatar)
                  <img src="{{ blog_asset('storage/' . $post->user->avatar) }}" alt="{{ $post->user->name }}">
                @else
                  <img src="{{ blog_asset('images/author.jpg') }}" alt="{{ $post->user->name }}">
                @endif
                <span>{{ $post->user->name }}</span>
              </a>
            </li>
            <li class="list-inline-item">
              <i class="ti-timer"></i>{{ $post->reading_time ?? '3' }} Min To Read
            </li>
            <li class="list-inline-item">
              <i class="ti-calendar"></i>{{ $post->published_at ? $post->published_at->format('d M, Y') : $post->created_at->format('d M, Y') }}
            </li>
            @if($post->tags->count() > 0)
            <li class="list-inline-item">
              <ul class="card-meta-tag list-inline">
                @foreach($post->tags->take(2) as $tag)
                <li class="list-inline-item">
                  <a href="{{ route('tags.show', $tag->slug) }}">{{ $tag->name }}</a>
                </li>
                @endforeach
              </ul>
            </li>
            @endif
          </ul>
          <p>{{ $post->excerpt ?: Str::limit(strip_tags($post->content), 100) }}</p>
          <a href="{{ route('post.show', $post->slug) }}" class="btn btn-outline-primary">Read More</a>
        </div>
      </article>
    </div>
    @empty
    <div class="col-12">
      <div class="text-center py-5">
        <p class="text-muted">No posts found.</p>
      </div>
    </div>
    @endforelse
  </div>
  
  @if(isset($posts) && $posts->hasPages())
  <div class="row">
    <div class="col-12">
      {{ $posts->links() }}
    </div>
  </div>
  @endif
</div>