@extends('layouts.app')

@section('title', 'Forgot Password - ' . config('app.name'))
@section('description', 'Reset your password')

@section('content')
<div class="py-4"></div>
<section class="section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-6">
        <div class="card">
          <div class="card-body p-4">
            <h2 class="h3 mb-4 text-center">Forgot Password</h2>
            
            <div class="mb-4 text-sm text-muted">
              Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.
            </div>
            
            <!-- Session Status -->
            @if (session('status'))
                <div class="alert alert-success mb-4">
                    {{ session('status') }}
                </div>
            @endif
            
            <form method="POST" action="{{ route('password.email') }}">
              @csrf
              
              <div class="form-group">
                <label for="email">Email Address</label>
                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" 
                       name="email" value="{{ old('email') }}" required autofocus>
                @error('email')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
              
              <div class="form-group">
                <button type="submit" class="btn btn-primary btn-block">Email Password Reset Link</button>
              </div>
            </form>
            
            <div class="text-center mt-3">
              <p>Remember your password? <a href="{{ route('login') }}">Login here</a></p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection