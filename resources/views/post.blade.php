@extends('layouts.app')

@section('title', $post->title . ' - ' . config('app.name'))
@section('description', $post->excerpt ?: Str::limit(strip_tags($post->content), 160))

@push('meta')
<meta name="post-slug" content="{{ $post->slug }}">
<meta property="article:published_time" content="{{ $post->published_at ? $post->published_at->toISOString() : $post->created_at->toISOString() }}">
<meta property="article:author" content="{{ $post->user->name }}">
@if($post->category)
<meta property="article:section" content="{{ $post->category->name }}">
@endif
@foreach($post->tags as $tag)
<meta property="article:tag" content="{{ $tag->name }}">
@endforeach
@endpush

@section('content')
<div class="py-4"></div>
<section class="section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-9 mb-5 mb-lg-0">
        <article class="single-post">
          @if($post->featured_image)
          <div class="post-slider mb-4">
            <img src="{{ blog_asset('storage/' . $post->featured_image) }}" class="card-img" alt="{{ $post->title }}">
          </div>
          @endif
          
          <h1 class="h2">{{ $post->title }}</h1>
          <ul class="card-meta my-3 list-inline">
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
              <i class="ti-calendar"></i>{{ $post->published_at ? $post->published_at->format('M d, Y') : $post->created_at->format('M d, Y') }}
            </li>
            @if($post->tags->count() > 0)
            <li class="list-inline-item">
              <ul class="card-meta-tag list-inline">
                @foreach($post->tags->take(3) as $tag)
                  <li class="list-inline-item"><a href="{{ route('tags.show', $tag->slug) }}">{{ $tag->name }}</a></li>
                @endforeach
              </ul>
            </li>
            @endif
          </ul>
          
          <div class="content">
            {!! $post->content !!}
          </div>
          
          @if($post->category)
          <div class="mt-4">
            <span class="badge badge-primary">
              <a href="{{ route('category.show', $post->category->slug) }}" class="text-white">
                {{ $post->category->name }}
              </a>
            </span>
          </div>
          @endif
        </article>
        
        @if(isset($related_posts) && $related_posts->count() > 0)
        <div class="mt-5">
          <h3 class="mb-4">Related Posts</h3>
          <div class="row">
            @foreach($related_posts as $relatedPost)
            <div class="col-md-4 mb-4">
              <article class="card">
                @if($relatedPost->featured_image)
                  <img class="card-img-top" src="{{ blog_asset('storage/' . $relatedPost->featured_image) }}" alt="{{ $relatedPost->title }}">
                @else
                  <img class="card-img-top" src="{{ blog_asset('images/post/post-1.jpg') }}" alt="{{ $relatedPost->title }}">
                @endif
                <div class="card-body">
                  <h5><a href="{{ route('post.show', $relatedPost->slug) }}" class="post-title">{{ Str::limit($relatedPost->title, 50) }}</a></h5>
                  <p class="card-text">{{ Str::limit(strip_tags($relatedPost->content), 80) }}</p>
                  <small class="text-muted">{{ $relatedPost->published_at ? $relatedPost->published_at->format('M d, Y') : $relatedPost->created_at->format('M d, Y') }}</small>
                </div>
              </article>
            </div>
            @endforeach
          </div>
        </div>
        @endif
        
        <!-- Comments section can be added here -->
      </div>
    </div>
  </div>
</section>

<script>
// Add single-post class to body for JavaScript tracking
document.body.classList.add('single-post');
</script>
@endsection