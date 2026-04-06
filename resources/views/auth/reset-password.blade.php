@extends('layouts.app')

@section('title', 'Reset Password - ' . config('app.name'))
@section('description', 'Reset your password')

@section('content')
<div class="py-4"></div>
<section class="section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-6">
        <div class="card">
          <div class="card-body p-4">
            <h2 class="h3 mb-4 text-center">Reset Password</h2>
            
            <form method="POST" action="{{ route('password.store') }}">
              @csrf
              
              <!-- Password Reset Token -->
              <input type="hidden" name="token" value="{{ $request->route('token') }}">
              
              <div class="form-group">
                <label for="email">Email Address</label>
                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" 
                       name="email" value="{{ old('email', $request->email) }}" required autofocus>
                @error('email')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
              
              <div class="form-group">
                <label for="password">New Password</label>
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
                <button type="submit" class="btn btn-primary btn-block">Reset Password</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection