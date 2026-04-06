@extends('layouts.app')

@section('title', 'Email Verification - ' . config('app.name'))
@section('description', 'Please verify your email address')

@section('content')
<div class="py-4"></div>
<section class="section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="card">
          <div class="card-body p-4 text-center">
            <i class="ti-email text-primary" style="font-size: 4rem;"></i>
            <h2 class="h3 mt-4 mb-4">Verify Your Email Address</h2>
            
            <div class="mb-4 text-muted">
              Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn't receive the email, we will gladly send you another.
            </div>
            
            @if (session('status') == 'verification-link-sent')
                <div class="alert alert-success mb-4">
                    A new verification link has been sent to the email address you provided during registration.
                </div>
            @endif
            
            <div class="d-flex justify-content-between">
              <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="btn btn-primary">Resend Verification Email</button>
              </form>
              
              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-link">Log Out</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection