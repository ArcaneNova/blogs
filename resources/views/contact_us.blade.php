@include('partials.header')

<section class="page-header">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <h1>Contact Us</h1>
      </div>
    </div>
  </div>
</section>

<section class="section-sm">
  <div class="container">
    <div class="row">
      <div class="col-lg-8 mx-auto">
        
        <div class="content mb-5">
          <h2 id="we-would-love-to-hear-from-you">We would Love To Hear From You&hellip;</h2>
          <br>
          <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Velit massa vitae felis augue. In venenatis scelerisque accumsan egestas mattis. Massa feugiat in sem pellentesque.</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        
        <form method="POST" action="{{ route('contact.store') }}">
          @csrf
          <div class="form-group">
            <label for="name">Your Name (Required)</label>
            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" 
                   placeholder="John Doe" value="{{ old('name') }}" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          <div class="form-group">
            <label for="email">Your Email Address (Required)</label>
            <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" 
                   placeholder="johndoe@gmail.com" value="{{ old('email') }}" required>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          <div class="form-group">
            <label for="reason">Reason For Contact</label>
            <input type="text" name="reason" id="reason" class="form-control @error('reason') is-invalid @enderror" 
                   placeholder="Advertising" value="{{ old('reason') }}">
            @error('reason')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          <div class="form-group">
            <label for="message">Your Message Here</label>
            <textarea name="message" id="message" class="form-control @error('message') is-invalid @enderror" 
                      placeholder="Lorem ipsum dolor sit amet..." required>{{ old('message') }}</textarea>
            @error('message')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          <button type="submit" class="btn btn-primary">Send Now</button>
        </form>
      </div>
    </div>
  </div>
</section>

@include('partials.footer')