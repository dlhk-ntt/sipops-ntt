  <footer class="main-footer" style="background-color: #F2F2F2; color: black">
    @php $visit = new App\Models\Visitor() @endphp
    <!-- Default to the left -->
    @if (!isset($simple_footer))
      <h5 class="p-2">{{ Cache::get('app')->code }}</h5>
      <div class="row p-2">
        <div class="col-xl-6">
          <h6>Sekretariat Pokja PPS NTT</h6>
          Jl. S. K. Lerik, Kec. Klp. Lima, Kota Kupang, Nusa Tenggara Timur
          <br><br>
          <div class="py-1">
            <span class="link-footer">&raquo; <a href="/home">{{ __('Beranda') }}</a></span>
            <span class="link-footer">&raquo; <a href="/about">{{ __('Tentang') }}</a></span>
            <span class="link-footer">&raquo; <a href="/guides">{{ __('Panduan') }}</a></span>
          </div>
          <div class="py-1">
            <span class="link-footer">&raquo; <a href="https://nttprov.go.id/" target="_blank">Portal Provinsi NTT</a></span>
            <span class="link-footer">&raquo; <a href="https://twitter.com/DLHK_ProvNTT" target="_blank">Twitter Dinas LHK NTT</a></span>
            <span class="link-footer">&raquo; <a href="https://pkps.menlhk.go.id/" target="_blank">Perhutanan Sosial</a></span>
            <span class="link-footer">&raquo; <a href="https://gokups.menlhk.go.id/" target="_blank">GoKUPS</a></span>
          </div>
        </div>
        <div class="col-xl-6 text-right">
          <div>
            {{-- <h6 class="d-inline-block p-2">Kemitraan</h6> --}}
            <a href="https://nttprov.go.id/" target="_blank" title="Provinsi Nusa Tenggara Timur">
              <img src="{{ asset('img/logo-NTT.png') }}" class="logo-footer p-2">
            </a>
            <a href="#" target="_blank" title="Provinsi Nusa Tenggara Timur">
              <img src="{{ asset('img/Canada.png') }}" class="logo-footer p-2">
            </a>
            <a href="https://www.cifor-icraf.org/id/" target="_blank" title="CIFOR-ICRAF Indonesia">
              <img src="{{ asset('img/CIFOR-ICRAF-logo.png') }}" class="logo-footer p-2">
            </a>
            <a href="https://lahanuntukkehidupan.id/" target="_blank" title="CIFOR-ICRAF Indonesia">
              <img src="{{ asset('img/lahanuntukkehidupan.png') }}" class="logo-footer p-2" style="height: 40px;">
            </a>
          </div>
          <div class="py-2">
            <span class="link-footer icraf-orange">Today's Visit: {{ number_format($visit->visitorToday(), 0, ',', '.') }}</span>
            <span class="link-footer icraf-orange">This Month's Visit: {{ number_format($visit->visitorMonth(), 0, ',', '.') }}</span>
            <span class="link-footer icraf-orange">This Year's Visit: {{ number_format($visit->visitorYear(), 0, ',', '.') }}</span>
            <span class="link-footer icraf-orange"><strong>Total Visit: {{ number_format($visit->visitorAll(), 0, ',', '.') }}</strong></span>
          </div>
        </div>
      </div>
    @endif
    <div class="row p-2"><div class="col-12">Copyright &copy; 2023 {{ (date("Y") > 2023 ? " - " . date("Y") : "") }} CIFOR-ICRAF Indonesia. All rights reserved.</div></div>
  </footer>
