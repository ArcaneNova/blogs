<div class="col-lg-8 mb-5 mb-lg-0">
  <h2 class="h5 section-title">Recent Posts</h2>
  
  @php
    $posts = $posts ?? \App\Models\Post::published()->with(['user', 'category', 'tags'])->latest('published_at')->paginate(5);
  @endphp
  
  @forelse($posts as $post)
  <article class="card mb-4">
    @if($post->featured_image)
    <div class="post-slider">
        <img src="{{ blog_asset('storage/' . $post->featured_image) }}" class="card-img-top" alt="{{ $post->title }}">
    </div>
    @else
    <div class="post-slider">
        <img src="{{ blog_asset('images/post/post-' . (($loop->index % 7) + 1) . '.jpg') }}" class="card-img-top" alt="{{ $post->title }}">
    </div>
    @endif
    <div class="card-body">
        <h3 class="mb-3">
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
        @if($post->category)
        <li class="list-inline-item">
            <ul class="card-meta-tag list-inline">
            <li class="list-inline-item">
              <a href="{{ route('category.show', $post->category->slug) }}">{{ $post->category->name }}</a>
            </li>
            </ul>
        </li>
        @endif
        </ul>
        <p>{{ $post->excerpt ?: Str::limit(strip_tags($post->content), 150) }}</p>
        <a href="{{ route('post.show', $post->slug) }}" class="btn btn-outline-primary">Read More</a>
    </div>
  </article>
  @empty
  <div class="text-center py-5">
    <p class="text-muted">No posts found.</p>
  </div>
  @endforelse
  
  @if($posts->hasPages())
  {{ $posts->links() }}
  @endif
</div>