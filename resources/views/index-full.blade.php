@extends('layouts.app')

@section('title', 'Full Layout - ' . config('app.name'))
@section('description', 'Full width blog layout showing all posts in a comprehensive view')

@section('content')
@include('partials.blocks.banner')
@include('partials.blocks.featured-post')

<section class="section-sm">
  <div class="container">
    <div class="row justify-content-center">
      @include('partials.blocks.post-full')
    </div>
  </div>
</section>
@endsection