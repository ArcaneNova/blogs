@extends('layouts.app')

@section('title', 'List with Right Sidebar - ' . config('app.name'))
@section('description', 'List layout blog with right sidebar displaying posts in detailed list format')

@section('content')
<div class="container">
    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8">
            <div class="post-list">
                @foreach($posts as $post)
                    <div class="card mb-4">
                        <div class="row no-gutters">
                            @if($post->featured_image)
                                <div class="col-md-4">
                                    <img src="{{ blog_asset('storage/' . $post->featured_image) }}" class="card-img h-100" alt="{{ $post->title }}" style="object-fit: cover;">
                                </div>
                            @endif
                            
                            <div class="col-md-{{ $post->featured_image ? '8' : '12' }}">
                                <div class="card-body h-100 d-flex flex-column">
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
                                    
                                    <h4 class="card-title">
                                        <a href="{{ route('post.show', $post->slug) }}">{{ $post->title }}</a>
                                    </h4>
                                    
                                    <p class="card-text flex-grow-1">{{ Str::limit($post->excerpt, 150) }}</p>
                                    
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
                    </div>
                @endforeach
            </div>
            
            <!-- Pagination -->
            <div class="row">
                <div class="col-12">
                    {{ $posts->links() }}
                </div>
            </div>
        </div>
        
        <!-- Sidebar -->
        <div class="col-lg-4">
            @include('partials.sidebar')
        </div>
    </div>
</div>
@endsection