@extends('partials.template')

@section('menu_content')
<div class="row">
    <div id="map-filter" class="col-2" style="height: 500px;">
        {{ __('Daerah') }}:
        <div class="m-1" style="height: 200px; overflow-y: scroll;">
            <div id="list-region">
                {{-- @foreach ($kabkota as $k)
                <div><input type="radio" name="region" value="{{ urlencode($k->name2) }}" onclick="showMap2()"> {{ $k->name2 }}</div>
                @endforeach --}}
            </div>
        </div>
        {{ __('Peta') }}:
        <div id="layers" class="m-1" style="height: 200px; overflow-y: scroll;">
            <div><input type="checkbox" class="layermap" value="piaps" onchange="$('#piaps-dtl').slideToggle();showMap2()"> PIAPS NTT</div>
            <div id="piaps-dtl" style="display: none"></div>
            {{-- <div><input type="checkbox" class="layermap" value="das" onchange="showMap2()"> DAS NTT</div> --}}
        </div>
        <button type="button" class="btn btn-secondary" onclick="location.reload()" title="{{ __('Muat ulang') }}"><i class="fas fa-sync"></i></button>
        <button id="btn_proses" disabled type="button" class="btn btn-primary" onclick="showMap2(true)">{{ __('Proses') }}</button>
    </div>
    <div id="interactive-map" class="col-10 embed-responsive">
        <iframe>Your browser isn't compatible</iframe>
    </div>
</div>
@stop

@section('customJSLibrary')
<script src="https://unpkg.com/shpjs@latest/dist/shp.js"></script>
@stop

@section('customJS')
arrKab = [];
optKab = '';
shp('{{ asset('shp-files') }}/NTT_kabupaten').then(function(data) {
    (data.features).forEach(a => arrKab.push(a.properties.NAMOBJ));
    arrKab.sort().forEach(a => optKab += '<div><input type="radio" name="region" value="'+encodeURI(a)+'" onclick="showMap2()"> '+a+'</div>');
    $('#list-region').html(optKab);
});

arrPIAPS = [];
optPIAPS = '';
shp('{{ asset('shp-files') }}/PIAPS').then(function(data) {
    (data.features).forEach(a => arrPIAPS.push(a.properties.Name_new));
    arrPIAPS.forEach(a => optPIAPS += '<div><input type="radio" name="optpiaps" value="'+encodeURI(a)+'" onclick="showMap2()"> '+a+'</div>');
    $('#piaps-dtl').html(optPIAPS);
});

showMap2();
showMap2();
@stop