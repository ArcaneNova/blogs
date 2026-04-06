@extends('layouts.app')

@section('title', 'Home - ' . config('app.name'))
@section('description', 'Welcome to our blog. Discover amazing content and stories.')

@section('content')
@include('partials.blocks.banner')
@include('partials.blocks.featured-post')

<section class="section-sm">
  <div class="container">
    <div class="row justify-content-center">
      @include('partials.blocks.post-full')
      @include('partials.sidebar')
    </div>
  </div>
</section>
@endsection