@include('partials.header')

<section class="error">
  <div class="container">
    <div class="row align-items-center justify-content-center min-vh-100">
      <div class="col-md-6 text-center">
        <div class="error-content">
          <h1 class="display-1 text-primary">404</h1>
          <h2 class="mb-4">Oops! Page Not Found</h2>
          <p class="lead mb-5">The page you are looking for doesn't exist. It might have been moved, deleted, or you entered the wrong URL.</p>
          
          <div class="error-actions">
            <a href="{{ url('/') }}" class="btn btn-primary me-3">
              <i class="ti-home"></i> Go Home
            </a>
            <a href="javascript:history.back()" class="btn btn-outline-secondary">
              <i class="ti-arrow-left"></i> Go Back
            </a>
          </div>

          <div class="mt-5">
            <form action="{{ route('search') }}" method="GET" class="search-form">
              <div class="input-group">
                <input type="text" name="q" class="form-control" placeholder="Search for posts...">
                <button class="btn btn-outline-primary" type="submit">
                  <i class="ti-search"></i>
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

@include('partials.footer')