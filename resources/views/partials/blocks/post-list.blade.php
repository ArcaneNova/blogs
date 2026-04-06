<div class="col-lg-8 mb-5 mb-lg-0">
  <h2 class="h5 section-title">Recent Posts</h2>
  @forelse($posts as $post)
  <article class="card mb-4">
    <div class="row card-body">
      <div class="col-md-4 mb-4 mb-md-0">
        @if($post->featured_image)
        <div class="post-slider slider-sm">
          <img src="{{ blog_asset('storage/' . $post->featured_image) }}" class="card-img" alt="{{ $post->title }}" style="height:200px; object-fit: cover;">
        </div>
        @else
        <div class="post-slider slider-sm">
          <img src="{{ blog_asset('images/post/post-1.jpg') }}" class="card-img" alt="{{ $post->title }}" style="height:200px; object-fit: cover;">
        </div>
        @endif
      </div>
      <div class="col-md-8">
        <h3 class="h4 mb-3">
          <a class="post-title" href="{{ route('post.show', $post->slug) }}">{{ $post->title }}</a>
        </h3>
        <ul class="card-meta list-inline">
          <li class="list-inline-item">
            <a href="#" class="card-meta-author">
              @if($post->user->avatar)
                <img src="{{ blog_asset('storage/' . $post->user->avatar) }}" alt="{{ $post->user->name }}">
              @else
                <img src="{{ blog_asset('images/john-doe.jpg') }}" alt="{{ $post->user->name }}">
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
              @foreach($post->tags->take(3) as $tag)
              <li class="list-inline-item">
                <a href="{{ route('tag.show', $tag->slug) }}">{{ $tag->name }}</a>
              </li>
              @endforeach
            </ul>
          </li>
          @endif
        </ul>
        <p>{{ $post->excerpt ?: Str::limit(strip_tags($post->content), 150) }}</p>
        <a href="{{ route('post.show', $post->slug) }}" class="btn btn-outline-primary">Read More</a>
      </div>
    </div>
  </article>
  @empty
  <div class="text-center py-5">
    <p class="text-muted">No posts found.</p>
  </div>
  @endforelse

  @if(isset($posts) && $posts->hasPages())
  {{ $posts->links() }}
  @endif
</div>