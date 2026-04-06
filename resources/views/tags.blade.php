@extends('layouts.app')

@section('content')
<section class="section">
  <div class="py-4"></div>
  <div class="container">
    <div class="row">
      <div class="col-lg-8 mb-5 mb-lg-0">
        <h1 class="h2 mb-4">All Tags</h1>
        <p class="text-muted mb-4">Browse posts by tags</p>
        
        <div class="widget">
          <div class="row">
            @forelse($tags as $tag)
            <div class="col-lg-4 col-md-6 mb-3">
              <div class="card h-100">
                <div class="card-body text-center">
                  <h5 class="card-title">
                    <a href="{{ route('tags.show', $tag->slug) }}" class="text-decoration-none">
                      {{ $tag->name }}
                    </a>
                  </h5>
                  <p class="card-text text-muted">
                    {{ $tag->posts_count }} {{ Str::plural('post', $tag->posts_count) }}
                  </p>
                  <a href="{{ route('tags.show', $tag->slug) }}" class="btn btn-outline-primary btn-sm">
                    View Posts
                  </a>
                </div>
              </div>
            </div>
            @empty
            <div class="col-12 text-center">
              <h3>No Tags Found</h3>
              <p class="text-muted">No tags available yet.</p>
            </div>
            @endforelse
          </div>
        </div>

        <!-- Pagination -->
        @if($tags->hasPages())
        <div class="row">
          <div class="col-12">
            {{ $tags->links() }}
          </div>
        </div>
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