@extends('layouts.admin')

@section('title', 'Category Details - ' . $category->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Category Details</h2>
    <div>
        <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-primary">
            <i class="fas fa-edit"></i> Edit Category
        </a>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Categories
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Name:</strong></div>
                    <div class="col-sm-9">{{ $category->name }}</div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Slug:</strong></div>
                    <div class="col-sm-9">
                        <code>{{ $category->slug }}</code>
                        <a href="{{ route('category.show', $category->slug) }}" class="btn btn-sm btn-outline-primary ms-2" target="_blank">
                            <i class="fas fa-external-link-alt"></i> View
                        </a>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Description:</strong></div>
                    <div class="col-sm-9">{{ $category->description ?: 'No description' }}</div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Status:</strong></div>
                    <div class="col-sm-9">
                        @if($category->status === 'active')
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-danger">Inactive</span>
                        @endif
                    </div>
                </div>
                
                @if($category->image)
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Image:</strong></div>
                    <div class="col-sm-9">
                        <img src="{{ blog_asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="img-thumbnail" style="max-width: 200px;">
                    </div>
                </div>
                @endif
                
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Posts Count:</strong></div>
                    <div class="col-sm-9">
                        {{ $category->posts->count() }} {{ Str::plural('post', $category->posts->count()) }}
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Created:</strong></div>
                    <div class="col-sm-9">{{ $category->created_at->format('F j, Y \a\t g:i A') }}</div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Last Updated:</strong></div>
                    <div class="col-sm-9">{{ $category->updated_at->format('F j, Y \a\t g:i A') }}</div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Recent Posts in this Category</h5>
            </div>
            <div class="card-body">
                @if($category->posts->count() > 0)
                    @foreach($category->posts->take(5) as $post)
                        <div class="d-flex align-items-center mb-2 pb-2 border-bottom">
                            @if($post->featured_image)
                                <img src="{{ blog_asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}" class="rounded me-2" style="width: 40px; height: 40px; object-fit: cover;">
                            @endif
                            <div class="flex-grow-1">
                                <h6 class="mb-1">
                                    <a href="{{ route('admin.posts.show', $post) }}" class="text-decoration-none">
                                        {{ Str::limit($post->title, 40) }}
                                    </a>
                                </h6>
                                <small class="text-muted">{{ $post->created_at->diffForHumans() }}</small>
                            </div>
                        </div>
                    @endforeach
                    
                    @if($category->posts->count() > 5)
                        <div class="text-center mt-3">
                            <a href="{{ route('admin.posts.index') }}?category={{ $category->id }}" class="btn btn-sm btn-outline-primary">
                                View All Posts
                            </a>
                        </div>
                    @endif
                @else
                    <p class="text-muted mb-0">No posts in this category yet.</p>
                @endif
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0">Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-primary">
                        <i class="fas fa-edit"></i> Edit Category
                    </a>
                    <a href="{{ route('category.show', $category->slug) }}" class="btn btn-outline-secondary" target="_blank">
                        <i class="fas fa-eye"></i> View on Site
                    </a>
                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Are you sure you want to delete this category?')">
                            <i class="fas fa-trash"></i> Delete Category
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection