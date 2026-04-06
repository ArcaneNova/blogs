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
      </div>
      <div class="col-lg-10 text-center">
        <img class="mb-5" src="{{ blog_asset('images/no-search-found.svg') }}" alt="No search results found">
        <h3>No Search Found</h3>
        <p class="text-muted">Sorry, we couldn't find any posts matching your search query. Try using different keywords or browse our categories.</p>
        <div class="mt-4">
          <a href="{{ url('/') }}" class="btn btn-primary">Back to Homepage</a>
          <a href="{{ url('/full') }}" class="btn btn-outline-primary ml-2">Browse All Posts</a>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection