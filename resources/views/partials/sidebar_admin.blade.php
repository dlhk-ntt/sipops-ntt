<div class="col-lg-3">
    <div class="card">
      <div class="card-body">
        <ul class="nav nav-pills nav-sidebar flex-column">
          <li class="nav-item">
            <a href="/admin/validation" class="nav-link {{ ($active == "validation") ? "active" : "" }}">
              <i class="fas fa-clipboard-check nav-icon"></i>
              <p>{{ __('Validasi Data') }}</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="/admin/user" class="nav-link {{ ($active == "user") ? "active" : "" }}">
              <i class="fas fa-users nav-icon"></i>
              <p>{{ __('Manajemen Pengguna') }}</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="/admin/author" class="nav-link {{ ($active == "author") ? "active" : "" }}">
              <i class="fas fa-file-alt nav-icon"></i>
              <p>{{ __('Penulis Artikel') }}</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="/admin/referencedata" class="nav-link {{ ($active == "referencedata") ? "active" : "" }}">
              <i class="fas fa-database nav-icon"></i>
              <p>{{ __('Data Referensi') }}</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="/admin/tabular" class="nav-link {{ ($active == "tabular") ? "active" : "" }}">
              <i class="fas fa-table nav-icon"></i>
              <p>{{ __('Struktur Tabular') }}</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="/admin/chart" class="nav-link {{ ($active == "chart") ? "active" : "" }}">
              <i class="fas fa-chart-line nav-icon"></i>
              <p>{{ __('Struktur Grafik') }}</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="/admin/infobox" class="nav-link {{ ($active == "infobox") ? "active" : "" }}">
              <i class="fas fa-square-full nav-icon"></i>
              <p>{{ __('Kotak Info') }}</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="/admin/shpfile-in" class="nav-link {{ ($active == "shpfile") ? "active" : "" }}">
              <i class="fas fa-map nav-icon"></i>
              <p>{{ __('Manajemen Data Spasial') }}</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="/admin/regulation" class="nav-link {{ ($active == "regulation") ? "active" : "" }}">
              <i class="fas fa-book-open nav-icon"></i>
              <p>{{ __('Regulasi') }}</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="/admin/appinfo" class="nav-link {{ ($active == "appinfo") ? "active" : "" }}">
              <i class="fas fa-info-circle nav-icon"></i>
              <p>{{ __('Info Aplikasi') }}</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="/admin/landaccess" class="nav-link {{ ($active == "landaccess") ? "active" : "" }}">
              <i class="fas fa-ticket-alt nav-icon"></i>
              <p>{{ __('Integrasi dengan Aplikasi Akses Lahan') }}</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="/admin/dashboard" class="nav-link {{ ($active == "dashboard") ? "active" : "" }}">
              <i class="fas fa-tachometer-alt nav-icon"></i>
              <p>{{ __('Kustomisasi Dashboard') }}</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="/admin/inbox" class="nav-link {{ ($active == "inbox") ? "active" : "" }}">
              <i class="fas fa-envelope nav-icon"></i>
              <p>{{ __('Kotak Masuk Pengunjung') }}</p>
            </a>
          </li>
        </ul>
      </div>
    </div>
  </div>
