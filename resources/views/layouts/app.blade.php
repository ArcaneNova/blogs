<!DOCTYPE html>
<html lang="en-us">
<head>
  <meta charset="utf-8">
  <title>@yield('title', config('app.name', 'Laravel Blog'))</title>
  
  <!-- mobile responsive meta -->
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
  <meta name="description" content="@yield('description', 'A beautiful blog built with Laravel')">
  <meta name="author" content="@yield('author', 'Laravel Blog')">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  
  @hasSection('keywords')
  <meta name="keywords" content="@yield('keywords')">
  @endif
  
  @hasSection('canonical')
  <link rel="canonical" href="@yield('canonical')">
  @endif
  
  @php
    $defaultTitle = trim(view()->yieldContent('title')) ?: config('app.name');
    $defaultDescription = trim(view()->yieldContent('description')) ?: 'A beautiful blog built with Laravel';
  @endphp
  
  <!-- Open Graph / Facebook -->
  <meta property="og:type" content="@yield('og_type', 'website')">
  <meta property="og:url" content="{{ url()->current() }}">
  <meta property="og:title" content="@yield('og_title', $defaultTitle)">
  <meta property="og:description" content="@yield('og_description', $defaultDescription)">
  <meta property="og:image" content="@yield('og_image', blog_asset('images/logo.png'))">
  <meta property="og:site_name" content="{{ config('app.name') }}">
  
  <!-- Twitter -->
  <meta property="twitter:card" content="@yield('twitter_card', 'summary_large_image')">
  <meta property="twitter:url" content="{{ url()->current() }}">
  <meta property="twitter:title" content="@yield('twitter_title', $defaultTitle)">
  <meta property="twitter:description" content="@yield('twitter_description', $defaultDescription)">
  <meta property="twitter:image" content="@yield('twitter_image', blog_asset('images/logo.png'))">
  
  @hasSection('twitter_site')
  <meta property="twitter:site" content="@yield('twitter_site')">
  @endif
  
  <!-- theme meta -->
  <meta name="theme-name" content="reader" />
  <meta name="robots" content="@yield('robots', 'index, follow')">

  <!-- plugins -->
  <link rel="stylesheet" href="{{ blog_asset('plugins/bootstrap/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ blog_asset('plugins/themify-icons/themify-icons.css') }}">
  <link rel="stylesheet" href="{{ blog_asset('plugins/slick/slick.css') }}">

  <!-- Main Stylesheet -->
  <link rel="stylesheet" href="{{ blog_asset('css/style.css') }}" media="screen">

  <!--Favicon-->
  <link rel="shortcut icon" href="{{ blog_asset('images/favicon.png') }}" type="image/x-icon">
  <link rel="icon" href="{{ blog_asset('images/favicon.png') }}" type="image/x-icon">

  @stack('meta')
</head>
<body>
  <!-- navigation -->
  @include('partials.header')
  
  <!-- main content -->
  @yield('content')
  
  <!-- footer -->
  @include('partials.footer')

  <!-- JS Plugins -->
  <script src="{{ blog_asset('plugins/jQuery/jquery.min.js') }}"></script>
  <script src="{{ blog_asset('plugins/bootstrap/bootstrap.min.js') }}"></script>
  <script src="{{ blog_asset('plugins/slick/slick.min.js') }}"></script>
  <script src="{{ blog_asset('plugins/instafeed/instafeed.min.js') }}"></script>
  
  <!-- Main Script -->
  <script src="{{ blog_asset('js/script.js') }}"></script>
  <script src="{{ blog_asset('js/newsletter.js') }}"></script>
  <script src="{{ blog_asset('js/advanced.js') }}"></script>
  
  @yield('scripts')
  
  @hasSection('schema')
  <script type="application/ld+json">
    @yield('schema')
  </script>
  @endif
  
  @hasSection('breadcrumb_schema')
  <script type="application/ld+json">
    @yield('breadcrumb_schema')
  </script>
  @endif
</body>
</html>