@extends('layouts.app')

@section('title', 'Unsubscribed - ' . config('app.name'))
@section('description', 'You have been successfully unsubscribed from our newsletter')

@section('content')
<div class="py-4"></div>
<section class="section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 text-center">
        <div class="mb-5">
          <i class="ti-check-box text-primary" style="font-size: 4rem;"></i>
          <h1 class="h2 mt-4 mb-3">Successfully Unsubscribed</h1>
          <p class="lead">You have been successfully removed from our newsletter.</p>
          <p class="text-muted">We're sorry to see you go! If you change your mind, you can always subscribe again.</p>
          
          @if(isset($newsletter))
            <div class="alert alert-info mt-4">
              <strong>{{ $newsletter->email }}</strong> has been unsubscribed from our mailing list.
            </div>
          @endif
          
          <div class="mt-4">
            <a href="{{ url('/') }}" class="btn btn-primary">Back to Homepage</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection