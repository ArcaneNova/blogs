@extends('layouts.app')

@section('content')
<section class="section">
  <div class="py-4"></div>
  <div class="container">
    <div class="row">
      <div class="col-lg-8 mb-5 mb-lg-0">
        <h1 class="h2 mb-4">Posts tagged with <mark>{{ $tag->name }}</mark></h1>
        <p class="text-muted">{{ $posts->total() }} {{ Str::plural('post', $posts->total()) }} found</p>
        
        @forelse($posts as $post)
        <article class="card mb-4">
          @if($post->featured_image)
          <div class="post-slider">
            <img src="{{ blog_asset('storage/' . $post->featured_image) }}" class="card-img-top" alt="{{ $post->title }}">
          </div>
          @endif
          <div class="card-body">
            <h3 class="mb-3"><a class="post-title" href="{{ route('post.show', $post->slug) }}">{{ $post->title }}</a></h3>
            <ul class="card-meta list-inline">
              <li class="list-inline-item">
                <a href="{{ route('author', $post->user->id) }}" class="card-meta-author">
                  <img src="{{ $post->user->avatar ? blog_asset('storage/' . $post->user->avatar) : blog_asset('images/author.jpg') }}" alt="{{ $post->user->name }}">
                  <span>{{ $post->user->name }}</span>
                </a>
              </li>
              <li class="list-inline-item">
                <i class="ti-timer"></i>{{ $post->read_time ?? '2' }} Min To Read
              </li>
              <li class="list-inline-item">
                <i class="ti-calendar"></i>{{ $post->published_at->format('M d, Y') }}
              </li>
              <li class="list-inline-item">
                <ul class="card-meta-tag list-inline">
                  @foreach($post->tags as $postTag)
                  <li class="list-inline-item"><a href="{{ route('tags.show', $postTag->slug) }}">{{ $postTag->name }}</a></li>
                  @endforeach
                </ul>
              </li>
            </ul>
            <p>{{ Str::limit($post->excerpt, 200) }}</p>
            <a href="{{ route('post.show', $post->slug) }}" class="btn btn-outline-primary">Read More</a>
          </div>
        </article>
        @empty
        <div class="text-center py-5">
          <h3>No Posts Found</h3>
          <p class="text-muted">No posts are tagged with "{{ $tag->name }}" yet.</p>
          <a href="{{ url('/') }}" class="btn btn-primary">Browse All Posts</a>
        </div>
        @endforelse

        <!-- Pagination -->
        @if($posts->hasPages())
        <nav class="blog-pagination justify-content-center d-flex">
          {{ $posts->links() }}
        </nav>
        @endif
      </div>

      <!-- Sidebar -->
      <div class="col-lg-4">
        @include('partials.sidebar')
      </div>
    </div>
  </div>
</section>
@endsection