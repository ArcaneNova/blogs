@extends('layouts.app')

@section('content')
<div class="py-3"></div>

<section class="section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-10 mb-4">
        <h1 class="h2 mb-4">Search results for 
          <mark>{{ $query }}</mark>
        </h1>
        <p class="text-muted">Found {{ $posts->total() }} {{ Str::plural('result', $posts->total()) }}</p>
      </div>
      <div class="col-lg-10">
        @forelse($posts as $post)
        <article class="card mb-4">
          <div class="row card-body">
            <div class="col-md-4 mb-4 mb-md-0">
              @if($post->featured_image)
              <div class="post-slider slider-sm">
                <img src="{{ blog_asset('storage/' . $post->featured_image) }}" class="card-img" alt="{{ $post->title }}" style="height:200px; object-fit: cover;">
              </div>
              @endif
            </div>
            <div class="col-md-8">
              <h3 class="h4 mb-3"><a class="post-title" href="{{ route('post.show', $post->slug) }}">{{ $post->title }}</a></h3>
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
                    @foreach($post->tags as $tag)
                    <li class="list-inline-item"><a href="{{ route('tags.show', $tag->slug) }}">{{ $tag->name }}</a></li>
                    @endforeach
                  </ul>
                </li>
              </ul>
              <p>{{ Str::limit($post->excerpt, 150) }}</p>
              <a href="{{ route('post.show', $post->slug) }}" class="btn btn-outline-primary">Read More</a>
            </div>
          </div>
        </article>
        @empty
        <div class="text-center">
          <h3>No posts found</h3>
          <p>Sorry, no posts matched your search criteria. Try different keywords.</p>
        </div>
        @endforelse
        
        <!-- Pagination -->
        @if(isset($posts) && $posts->hasPages())
        <div class="row">
          <div class="col-12">
            {{ $posts->appends(['q' => $query])->links() }}
          </div>
        </div>
        @endif
      </div>
    </div>
  </div>
</section>
@endsection