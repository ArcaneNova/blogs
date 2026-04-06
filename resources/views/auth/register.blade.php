@extends('layouts.app')

@section('title', 'Register - ' . config('app.name'))
@section('description', 'Create your account to join our blog community')

@section('content')
<div class="py-4"></div>
<section class="section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-6">
        <div class="card">
          <div class="card-body p-4">
            <h2 class="h3 mb-4 text-center">Create Account</h2>
            
            <form method="POST" action="{{ route('register') }}">
              @csrf
              
              <div class="form-group">
                <label for="name">Full Name</label>
                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" 
                       name="name" value="{{ old('name') }}" required autofocus>
                @error('name')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
              
              <div class="form-group">
                <label for="email">Email Address</label>
                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" 
                       name="email" value="{{ old('email') }}" required>
                @error('email')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
              
              <div class="form-group">
                <label for="password">Password</label>
                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" 
                       name="password" required>
                @error('password')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
              
              <div class="form-group">
                <label for="password_confirmation">Confirm Password</label>
                <input id="password_confirmation" type="password" class="form-control" 
                       name="password_confirmation" required>
              </div>
              
              <div class="form-group">
                <button type="submit" class="btn btn-primary btn-block">Create Account</button>
              </div>
            </form>
            
            <div class="text-center mt-3">
              <p>Already have an account? <a href="{{ route('login') }}">Login here</a></p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection