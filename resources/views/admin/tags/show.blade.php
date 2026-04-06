@extends('layouts.admin')

@section('title', 'Tag Details')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">Tag: {{ $tag->name }}</h4>
                    <div>
                        <a href="{{ route('admin.tags.edit', $tag) }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-edit"></i> Edit Tag
                        </a>
                        <a href="{{ route('admin.tags.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Back to Tags
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="150">Name:</th>
                                    <td>{{ $tag->name }}</td>
                                </tr>
                                <tr>
                                    <th>Slug:</th>
                                    <td><code>{{ $tag->slug }}</code></td>
                                </tr>
                                <tr>
                                    <th>Description:</th>
                                    <td>{{ $tag->description ?: 'No description provided' }}</td>
                                </tr>
                                <tr>
                                    <th>Posts Count:</th>
                                    <td>
                                        <span class="badge badge-info">{{ $tag->posts->count() }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Created:</th>
                                    <td>{{ $tag->created_at->format('F d, Y \a\t g:i A') }}</td>
                                </tr>
                                <tr>
                                    <th>Last Updated:</th>
                                    <td>{{ $tag->updated_at->format('F d, Y \a\t g:i A') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tag's Posts -->
    @if($tag->posts->count() > 0)
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Recent Posts with this Tag ({{ $tag->posts->count() }} of {{ $tag->posts()->count() }} total)</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Author</th>
                                    <th>Status</th>
                                    <th>Category</th>
                                    <th>Published</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($tag->posts as $post)
                                <tr>
                                    <td>
                                        <a href="{{ route('post.show', $post->slug) }}" target="_blank">
                                            {{ Str::limit($post->title, 50) }}
                                        </a>
                                    </td>
                                    <td>{{ $post->user->name }}</td>
                                    <td>
                                        <span class="badge badge-{{ $post->status === 'published' ? 'success' : 'secondary' }}">
                                            {{ ucfirst($post->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $post->category->name ?? 'Uncategorized' }}</td>
                                    <td>{{ $post->published_at ? $post->published_at->format('M d, Y') : '-' }}</td>
                                    <td>
                                        <a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-sm btn-primary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center">
                    <h5>No Posts Found</h5>
                    <p class="text-muted">No posts are using this tag yet.</p>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection