@extends('layouts.app')

@section('title', 'List Layout - ' . config('app.name'))
@section('description', 'List view blog layout with sidebar showing posts in a detailed list format')

@section('content')
@include('partials.blocks.banner')
@include('partials.blocks.featured-post')

<section class="section-sm">
  <div class="container">
    <div class="row justify-content-center">
      @include('partials.blocks.post-list')
      @include('partials.sidebar')
    </div>
  </div>
</section>
@endsection