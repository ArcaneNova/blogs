@extends('layouts.app')

@section('title', 'Resubscribed - ' . config('app.name'))
@section('description', 'You have been successfully resubscribed to our newsletter')

@section('content')
<div class="py-4"></div>
<section class="section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 text-center">
        <div class="mb-5">
          <i class="ti-email text-primary" style="font-size: 4rem;"></i>
          <h1 class="h2 mt-4 mb-3">Welcome Back!</h1>
          <p class="lead">You have been successfully resubscribed to our newsletter.</p>
          <p class="text-muted">Thank you for rejoining our community! You'll receive our latest updates and articles.</p>
          
          @if(isset($newsletter))
            <div class="alert alert-success mt-4">
              <strong>{{ $newsletter->email }}</strong> has been added back to our mailing list.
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