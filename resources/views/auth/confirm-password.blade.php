@extends('layouts.app')

@section('title', 'Confirm Password - ' . config('app.name'))
@section('description', 'Please confirm your password before continuing')

@section('content')
<div class="py-4"></div>
<section class="section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-6">
        <div class="card">
          <div class="card-body p-4">
            <h2 class="h3 mb-4 text-center">Confirm Password</h2>
            
            <div class="mb-4 text-sm text-muted">
              This is a secure area of the application. Please confirm your password before continuing.
            </div>
            
            <form method="POST" action="{{ route('password.confirm') }}">
              @csrf
              
              <div class="form-group">
                <label for="password">Password</label>
                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" 
                       name="password" required autofocus>
                @error('password')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
              
              <div class="form-group">
                <button type="submit" class="btn btn-primary btn-block">Confirm</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection