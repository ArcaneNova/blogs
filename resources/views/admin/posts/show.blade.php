@extends('layouts.admin')

@section('title', 'View Post')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>{{ $post->title }}</h2>
    <div>
        <a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-primary">
            <i class="fas fa-edit"></i> Edit
        </a>
        <a href="{{ route('admin.posts.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Posts
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                @if($post->featured_image)
                    <div class="mb-4">
                        <img src="{{ blog_asset('storage/' . $post->featured_image) }}" 
                             alt="{{ $post->title }}" 
                             class="img-fluid">
                    </div>
                @endif

                @if($post->excerpt)
                    <div class="mb-4">
                        <h5>Excerpt</h5>
                        <p class="text-muted">{{ $post->excerpt }}</p>
                    </div>
                @endif

                <div class="mb-4">
                    <h5>Content</h5>
                    <div class="content">
                        {!! nl2br(e($post->content)) !!}
                    </div>
                </div>

                @if($post->meta_title || $post->meta_description)
                    <div class="card bg-light">
                        <div class="card-header">
                            <h6>SEO Information</h6>
                        </div>
                        <div class="card-body">
                            @if($post->meta_title)
                                <p><strong>Meta Title:</strong> {{ $post->meta_title }}</p>
                            @endif
                            @if($post->meta_description)
                                <p><strong>Meta Description:</strong> {{ $post->meta_description }}</p>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Post Information</h5>
            </div>
            <div class="card-body">
                <p><strong>Author:</strong> {{ $post->user->name }}</p>
                <p><strong>Status:</strong> 
                    <span class="badge bg-{{ $post->status === 'published' ? 'success' : 'warning' }}">
                        {{ ucfirst($post->status) }}
                    </span>
                </p>
                @if($post->category)
                    <p><strong>Category:</strong> {{ $post->category->name }}</p>
                @endif
                @if($post->tags->count() > 0)
                    <p><strong>Tags:</strong></p>
                    <div>
                        @foreach($post->tags as $tag)
                            <span class="badge bg-secondary me-1">{{ $tag->name }}</span>
                        @endforeach
                    </div>
                @endif
                <p><strong>Featured:</strong> {{ $post->is_featured ? 'Yes' : 'No' }}</p>
                <p><strong>Created:</strong> {{ $post->created_at->format('M d, Y H:i') }}</p>
                <p><strong>Updated:</strong> {{ $post->updated_at->format('M d, Y H:i') }}</p>
                @if($post->published_at)
                    <p><strong>Published:</strong> {{ $post->published_at->format('M d, Y H:i') }}</p>
                @endif
                <p><strong>Slug:</strong> <code>{{ $post->slug }}</code></p>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h5>Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-primary">
                        <i class="fas fa-edit"></i> Edit Post
                    </a>
                    <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" 
                          onsubmit="return confirm('Are you sure you want to delete this post?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="fas fa-trash"></i> Delete Post
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection