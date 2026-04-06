@extends('layouts.app')

@section('title', 'Grid Layout - ' . config('app.name'))
@section('description', 'Browse our blog posts in a beautiful grid layout.')

@section('content')
@include('partials.blocks.banner')
@include('partials.blocks.featured-post')

<section class="section-sm">
  <div class="container">
    <div class="row justify-content-center">
      @include('partials.blocks.post-grid')
    </div>
  </div>
</section>
@endsection