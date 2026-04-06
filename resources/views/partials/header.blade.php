<!-- navigation -->
<header class="navigation fixed-top">
  <div class="container">
    <nav class="navbar navbar-expand-lg navbar-white">
      @php
        $site_settings = \App\Models\Setting::whereIn('key', ['site_name', 'site_logo'])->pluck('value', 'key')->toArray();
      @endphp
      
      <a class="navbar-brand order-1" href="{{ url('/') }}">
        <img class="img-fluid" width="100px" src="{{ !empty($site_settings['site_logo']) ? blog_asset('storage/' . $site_settings['site_logo']) : blog_asset('images/logo.png') }}"
          alt="{{ $site_settings['site_name'] ?? config('app.name') }}">
      </a>
      <div class="collapse navbar-collapse text-center order-lg-2 order-3" id="navigation">
        @php
          $mainMenu = get_menu('main-navigation');
        @endphp
        
        @if($mainMenu && $mainMenu->items->count() > 0)
          <ul class="navbar-nav mx-auto">
            @foreach($mainMenu->items as $item)
              <li class="nav-item {{ $item->children->count() > 0 ? 'dropdown' : '' }}">
                @if($item->children->count() > 0)
                  <a class="nav-link" href="{{ $item->url }}" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    @if($item->icon)<i class="{{ $item->icon }}"></i> @endif{{ $item->title }} <i class="ti-angle-down ml-1"></i>
                  </a>
                  <div class="dropdown-menu">
                    @foreach($item->children as $child)
                      <a class="dropdown-item" href="{{ $child->url }}"{{ $child->target === '_blank' ? ' target="_blank"' : '' }}>
                        @if($child->icon)<i class="{{ $child->icon }}"></i> @endif{{ $child->title }}
                      </a>
                    @endforeach
                  </div>
                @else
                  <a class="nav-link" href="{{ $item->url }}"{{ $item->target === '_blank' ? ' target="_blank"' : '' }}>
                    @if($item->icon)<i class="{{ $item->icon }}"></i> @endif{{ $item->title }}
                  </a>
                @endif
              </li>
            @endforeach
          </ul>
        @else
          <!-- Fallback static menu if no dynamic menu is available -->
          <ul class="navbar-nav mx-auto">
            <li class="nav-item">
              <a class="nav-link" href="{{ url('/') }}">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ url('/about-us') }}">About</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{ url('/contact-us') }}">Contact</a>
            </li>
          </ul>
        @endif
      </div>

      <div class="order-2 order-lg-3 d-flex align-items-center">
        <select class="m-2 border-0 bg-transparent" id="select-language">
          <option id="en" value="" selected>En</option>
          <option id="fr" value="">Fr</option>
        </select>
        
        <!-- search -->
        <form class="search-bar" action="{{ route('search') }}" method="GET">
          <input id="search-query" name="q" type="search" placeholder="Type &amp; Hit Enter...">
        </form>
        
        <button class="navbar-toggler border-0 order-1" type="button" data-toggle="collapse" data-target="#navigation">
          <i class="ti-menu"></i>
        </button>
      </div>

    </nav>
  </div>
</header>
<!-- /navigation -->
