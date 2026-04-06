@extends('layouts.app')

@section('title', 'Full with Right Sidebar - ' . config('app.name'))
@section('description', 'Full layout blog with right sidebar featuring comprehensive post display')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-9">
            @if($posts->count() > 0)
                <!-- Featured Post -->
                <div class="featured-post mb-5">
                    @php $featuredPost = $posts->first(); @endphp
                    <div class="card">
                        @if($featuredPost->featured_image)
                            <img src="{{ blog_asset('storage/' . $featuredPost->featured_image) }}" class="card-img-top" alt="{{ $featuredPost->title }}" style="height: 400px; object-fit: cover;">
                        @endif
                        
                        <div class="card-body">
                            <ul class="card-meta list-inline mb-3">
                                <li class="list-inline-item">
                                    <img src="{{ $featuredPost->author->avatar ? blog_asset('storage/' . $featuredPost->author->avatar) : blog_asset('images/author.jpg') }}" 
                                         alt="{{ $featuredPost->author->name }}" class="card-meta-author">
                                    <a href="{{ route('author', $featuredPost->author->id) }}">{{ $featuredPost->author->name }}</a>
                                </li>
                                <li class="list-inline-item">
                                    <i class="ti-calendar"></i>{{ $featuredPost->created_at->format('M d, Y') }}
                                </li>
                            </ul>
                            
                            <h2 class="card-title">
                                <a href="{{ route('post.show', $featuredPost->slug) }}">{{ $featuredPost->title }}</a>
                            </h2>
                            
                            <p class="card-text">{{ Str::limit($featuredPost->excerpt, 200) }}</p>
                            
                            <ul class="card-meta-tag list-inline">
                                @foreach($featuredPost->tags as $tag)
                                    <li class="list-inline-item">
                                        <a href="{{ route('tags.show', $tag->slug) }}">{{ $tag->name }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
                
                <!-- Other Posts -->
                <div class="row">
                    @foreach($posts->skip(1) as $post)
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="card h-100">
                                @if($post->featured_image)
                                    <img src="{{ blog_asset('storage/' . $post->featured_image) }}" class="card-img-top" alt="{{ $post->title }}" style="height: 200px; object-fit: cover;">
                                @endif
                                
                                <div class="card-body d-flex flex-column">
                                    <ul class="card-meta list-inline mb-2">
                                        <li class="list-inline-item">
                                            <img src="{{ $post->author->avatar ? blog_asset('storage/' . $post->author->avatar) : blog_asset('images/author.jpg') }}" 
                                                 alt="{{ $post->author->name }}" class="card-meta-author">
                                            <a href="{{ route('author', $post->author->id) }}">{{ $post->author->name }}</a>
                                        </li>
                                        <li class="list-inline-item">
                                            <i class="ti-calendar"></i>{{ $post->created_at->format('M d, Y') }}
                                        </li>
                                    </ul>
                                    
                                    <h5 class="card-title">
                                        <a href="{{ route('post.show', $post->slug) }}">{{ $post->title }}</a>
                                    </h5>
                                    
                                    <p class="card-text flex-grow-1">{{ Str::limit($post->excerpt, 100) }}</p>
                                    
                                    <ul class="card-meta-tag list-inline mt-auto">
                                        @foreach($post->tags as $tag)
                                            <li class="list-inline-item">
                                                <a href="{{ route('tags.show', $tag->slug) }}">{{ $tag->name }}</a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
            
            <!-- Pagination -->
            <div class="row">
                <div class="col-12">
                    {{ $posts->links() }}
                </div>
            </div>
        </div>
        
        <!-- Sidebar -->
        <div class="col-lg-3">
            @include('partials.sidebar')
        </div>
    </div>
</div>
@endsection