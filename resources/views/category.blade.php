@extends('layouts.app')

@section('title', $category->name . ' - ' . config('app.name'))
@section('description', $category->description ?: 'Browse posts in the ' . $category->name . ' category')

@section('content')
<div class="py-4"></div>
<section class="section">
  <div class="container">
    <div class="row">
      <div class="col-lg-8 mb-5 mb-lg-0">
        <div class="row">
          <div class="col-12">
            <div class="mb-4">
              <h1 class="h2 mb-2">{{ $category->name }}</h1>
              @if($category->description)
                <p class="text-muted">{{ $category->description }}</p>
              @endif
              <div class="border-bottom border-default mb-4"></div>
            </div>
          </div>
        </div>

        <div class="row">
          @if($posts->count() > 0)
            @foreach($posts as $post)
              <div class="col-lg-6 mb-4">
                <article class="card">
                  @if($post->featured_image)
                    <img class="card-img-top" src="{{ blog_asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}">
                  @else
                    <img class="card-img-top" src="{{ blog_asset('images/post/post-1.jpg') }}" alt="{{ $post->title }}">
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
                        <i class="ti-calendar"></i>{{ $post->published_at ? $post->published_at->format('M d, Y') : $post->created_at->format('M d, Y') }}
                      </li>
                    </ul>
                    <p>{{ $post->excerpt ?: Str::limit(strip_tags($post->content), 100) }}</p>
                    <a href="{{ route('post.show', $post->slug) }}" class="btn btn-outline-primary">Read More</a>
                  </div>
                </article>
              </div>
            @endforeach
          @else
            <div class="col-12">
              <div class="text-center">
                <h3>No posts found in this category</h3>
                <p>There are currently no published posts in the {{ $category->name }} category.</p>
                <a href="{{ url('/') }}" class="btn btn-primary">Browse All Posts</a>
              </div>
            </div>
          @endif
        </div>

        @if($posts->hasPages())
        <div class="row">
          <div class="col-12">
            <nav class="mt-4">
              {{ $posts->links() }}
            </nav>
          </div>
        </div>
        @endif
      </div>
      
      @include('partials.sidebar')
    </div>
  </div>
</section>
@endsection