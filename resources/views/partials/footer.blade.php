<footer class="footer">
  <svg class="footer-border" height="214" viewBox="0 0 2204 214" fill="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M2203 213C2136.58 157.994 1942.77 -33.1996 1633.1 53.0486C1414.13 114.038 1200.92 188.208 967.765 118.127C820.12 73.7483 263.977 -143.754 0.999958 158.899"
      stroke-width="2" />
  </svg>
  
  <div class="instafeed text-center mb-5">
      <h2 class="h3 mb-4">INSTAGRAM POST</h2>
      
      <div class="instagram-slider">
        <div class="instagram-post"><img src="{{blog_asset('images/instagram/1.jpg')}}"></div>
        <div class="instagram-post"><img src="{{blog_asset('images/instagram/2.jpg')}}"></div>
        <div class="instagram-post"><img src="{{blog_asset('images/instagram/4.jpg')}}"></div>
        <div class="instagram-post"><img src="{{blog_asset('images/instagram/3.jpg')}}"></div>
        <div class="instagram-post"><img src="{{blog_asset('images/instagram/2.jpg')}}"></div>
        <div class="instagram-post"><img src="{{blog_asset('images/instagram/1.jpg')}}"></div>
        <div class="instagram-post"><img src="{{blog_asset('images/instagram/3.jpg')}}"></div>
        <div class="instagram-post"><img src="{{blog_asset('images/instagram/4.jpg')}}"></div>
        <div class="instagram-post"><img src="{{blog_asset('images/instagram/2.jpg')}}"></div>
        <div class="instagram-post"><img src="{{blog_asset('images/instagram/4.jpg')}}"></div>
      </div>
  </div>
  
  <div class="container">
      <div class="row align-items-center">
      <div class="col-md-5 text-center text-md-left mb-4">
          @php
            $footerMenu = get_menu('footer-menu');
          @endphp
          
          @if($footerMenu && $footerMenu->items->count() > 0)
            <ul class="list-inline footer-list mb-0">
              @foreach($footerMenu->items as $item)
                <li class="list-inline-item">
                  <a href="{{ $item->url }}"{{ $item->target === '_blank' ? ' target="_blank"' : '' }}>
                    @if($item->icon)<i class="{{ $item->icon }}"></i> @endif{{ $item->title }}
                  </a>
                </li>
              @endforeach
            </ul>
          @else
            <!-- Fallback static footer links -->
            <ul class="list-inline footer-list mb-0">
              <li class="list-inline-item"><a href="{{ url('privacy-policy') }}">Privacy Policy</a></li>
              <li class="list-inline-item"><a href="{{ url('terms-conditions') }}">Terms Conditions</a></li>
            </ul>
          @endif
      </div>
      <div class="col-md-2 text-center mb-4">
          @php
            $footer_settings = \App\Models\Setting::whereIn('key', ['site_name', 'site_logo', 'social_facebook', 'social_twitter', 'social_linkedin', 'social_github', 'social_youtube'])->pluck('value', 'key')->toArray();
          @endphp
          <a href="{{ url('/') }}"><img class="img-fluid" width="100px" src="{{ !empty($footer_settings['site_logo']) ? blog_asset('storage/' . $footer_settings['site_logo']) : blog_asset('images/logo.png') }}" alt="{{ $footer_settings['site_name'] ?? config('app.name') }}"></a>
      </div>
      <div class="col-md-5 text-md-right text-center mb-4">
          <ul class="list-inline footer-list mb-0">
          @if(!empty($footer_settings['social_facebook']))
          <li class="list-inline-item"><a href="{{ $footer_settings['social_facebook'] }}"><i class="ti-facebook"></i></a></li>
          @endif
          @if(!empty($footer_settings['social_twitter']))
          <li class="list-inline-item"><a href="{{ $footer_settings['social_twitter'] }}"><i class="ti-twitter-alt"></i></a></li>
          @endif
          @if(!empty($footer_settings['social_linkedin']))
          <li class="list-inline-item"><a href="{{ $footer_settings['social_linkedin'] }}"><i class="ti-linkedin"></i></a></li>
          @endif
          @if(!empty($footer_settings['social_github']))
          <li class="list-inline-item"><a href="{{ $footer_settings['social_github'] }}"><i class="ti-github"></i></a></li>
          @endif
          @if(!empty($footer_settings['social_youtube']))
          <li class="list-inline-item"><a href="{{ $footer_settings['social_youtube'] }}"><i class="ti-youtube"></i></a></li>
          @endif
          </ul>
      </div>
      <div class="col-12">
          <div class="border-bottom border-default"></div>
      </div>
      </div>
  </div>
  </footer>