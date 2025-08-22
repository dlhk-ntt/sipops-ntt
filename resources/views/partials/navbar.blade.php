<nav class="main-header navbar navbar-expand-xl navbar-light navbar-white">
    <div class="container">
      <a href="/" class="navbar-brand">
        <img src="{{ asset('img') }}/{{ strlen(Cache::get('app')->logo) ? Cache::get('app')->logo : 'NO_IMAGE.png' }}" alt="Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light"><b>{{ Cache::get('app')->code }}</b></span>
      </a>

      <button class="navbar-toggler order-1" type="button" data-toggle="collapse" data-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarCollapse">
        <!-- Left navbar links -->
        <ul class="navbar-nav">
          <li class="nav-item dropdown d-sm-inline-block">
            <a href="/interactive-map" class="nav-link"><i class='fas fa-map-marker-alt'></i> {{ __('Peta') }}</a>
          </li>
          <li class="nav-item dropdown d-sm-inline-block">
            <a href="https://ps.lahanuntukkehidupan.id/" class="nav-link"><i class='fas fa-map'></i> {{ __('Akses Lahan') }}</a>
          </li>
          <li class="nav-item dropdown d-sm-inline-block">
            <a href="#" id="dropdownData" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="nav-link dropdown-toggle"><i class='fas fa-chart-pie'></i> {{ __('Data') }}</a>
            <ul aria-labelledby="dropdownData" class="dropdown-menu border-0 shadow">
              <li><a class="dropdown-item" href="/tabular">{{ __('Tabular') }}</a></li>
              <li><a class="dropdown-item" href="/chart">{{ __('Grafik') }}</a>
              </li>
            </ul>
          </li>
          <li class="nav-item dropdown d-sm-inline-block">
            <a href="/gallery" class="nav-link"><i class='fas fa-photo-video'></i> {{ __('Galeri') }}</a>
          </li>
          <li class="nav-item dropdown d-sm-inline-block">
            <a href="#" id="dropdownCommodities" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="nav-link dropdown-toggle"><i class='fas fa-exchange-alt'></i> {{ __('Komoditas') }}</a>
            <ul aria-labelledby="dropdownCommodities" class="dropdown-menu border-0 shadow">
              <li><a class="dropdown-item" href="/commodity/hhk">{{ __('Hasil Hutan Kayu') }}</a></li>
              <li><a class="dropdown-item" href="/commodity/hhbk">{{ __('Hasil Hutan Bukan Kayu') }}</a></li>
            </ul>
          </li>
          <li class="nav-item dropdown d-sm-inline-block">
            <a href="/article" class="nav-link"><i class='fas fa-newspaper'></i> {{ __('Artikel') }}</a>
          </li>
          <li class="nav-item dropdown d-sm-inline-block">
            <a href="/regulation" class="nav-link"><i class='fas fa-book-open'></i> {{ __('Regulasi') }}</a>
          </li>
          <li class="nav-item dropdown d-sm-inline-block">
            <a href="#" id="dropdownAbout" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="nav-link dropdown-toggle"><i class='fas fa-info-circle'></i> {{ __('Tentang') }}</a>
            <ul aria-labelledby="dropdownAbout" class="dropdown-menu border-0 shadow">
              <li><a class="dropdown-item" href="/about">{{ __('Tentang') . ' ' . Cache::get('app')->code }}</a></li>
              <li><a class="dropdown-item" href="/guides">{{ __('Panduan') }}</a></li>
              <li><a class="dropdown-item" href="/contact">{{ __('Hubungi Kami') }}</a></li>
            </ul>
          </li>
        </ul>
      </div>

      <!-- Right navbar links -->
      <ul class="navbar-nav ml-auto">
        <!-- Navbar Search -->
        <li class="nav-item">
          <a class="nav-link" data-widget="navbar-search" href="#" role="button">
            <i class="fas fa-search"></i>
          </a>
          <div class="navbar-search-block">
            <form class="form-inline" action="/search" method="POST">
              @csrf
              <div class="input-group input-group-sm">
                <input id="query" name="query" class="form-control form-control-navbar" type="search" placeholder="{{ __('Cari...') }}" aria-label="Search" autocomplete="off">
                <div class="input-group-append">
                  <button class="btn btn-navbar" type="submit">
                    <i class="fas fa-search"></i>
                  </button>
                  <button class="btn btn-navbar" type="button" data-widget="navbar-search">
                    <i class="fas fa-times"></i>
                  </button>
                </div>
              </div>
            </form>
          </div>
        </li>
      </ul>
      <!-- Language -->
      <div class="dropdown" title="{{ __('Pilih bahasa') }}">
        <button class="btn btn-light dropdown-toggle" type="button" id="dropdownLang" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">{{ strtoupper(config('app.locale')) }}</button>
        <div class="dropdown-menu" aria-labelledby="dropdownLang">
          <a class="dropdown-item" href="{{ url('lang/id') }}">ID</a>
          <a class="dropdown-item" href="{{ url('lang/en') }}">EN</a>
        </div>
      </div>
      <!-- Login/logout -->
      @auth
      <ul class="navbar-nav">
      <li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="#">
          <i class="fas fa-cogs"></i>
          <span id="nav-badge" class="badge badge-danger navbar-badge d-none">XXX</span>
        </a>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
          <span class="dropdown-item"><i class="fas fa-user mr-2"></i> {{ Auth::user()->name }} [{{ Auth::user()->role }}]</span>
          <div class="dropdown-divider"></div>
          <span class="dropdown-item"><a href="#" onclick="openNotification()"><i class="far fa-bell mr-2"></i> {{ __("Notifikasi") }} <span id="dropdown-badge" class="badge badge-danger d-none">XXX</span></a></span>
          @if (Auth::user()->role == "admin")
            {{-- <span class="dropdown-item"><a href="/admin" target="_blank"><i class="fas fa-wrench mr-2"></i> {{ __('Pengaturan Aplikasi') }}</a></span> --}}
            <span class="dropdown-item"><a href="#" onclick="openSetting()"><i class="fas fa-wrench mr-2"></i> {{ __('Pengaturan Aplikasi') }}</a></span>
            <div class="dropdown-divider"></div>
          @endif
          <span class="dropdown-footer" style="float:right">
            <a href="/logout" class="btn btn-danger btn-sm"><i class="fas fa-sign-out-alt"></i> {{ __('Keluar') }}</a>
          </span>
        </div>
      </li>
      </ul>
      @else
      <a id="btnLogin" class="btn btn-primary" href="/login" title="{{ __('Masuk') }}"><i class="fas fa-power-off"></i></a>
      @endauth
      </div>
  </nav>
