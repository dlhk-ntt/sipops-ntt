@extends('partials.template')

@section('customCSSLibrary')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css" integrity="sha256-kLaT2GOSpHechhsozzB+flnD+zUyjE2LlfWPgU04xyI=" crossorigin=""/>
@stop

@section('menu_content')
<div class="row">
    <div id="map-filter" class="col-2" style="height: 500px; overflow-y: scroll;">
        Daerah:
        <div id="list-region"></div>
    </div>
    <div id="land-access-map" class="col-10"></div>
</div>
@stop

@section('customJSLibrary')
<script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js" integrity="sha256-WBkoXOwTeyKclOHuWtc+i2uENFpDZ9YPdf5Hf+D7ewM=" crossorigin=""></script>
<script src="https://unpkg.com/shpjs@latest/dist/shp.js"></script>
<script src="https://unpkg.com/esri-leaflet@3.0.9/dist/esri-leaflet.js" integrity="sha512-ntXnfredM79RvwdpzwKAzGZpWMs4KC2Qn0DE8zfRyVUor/oWRd4bX9D18z8mUZqHlqVvpei0/E9ZIXMMM1fR5A==" crossorigin=""></script>
<script src='https://unpkg.com/@turf/turf@6/turf.min.js'></script>
@stop

@section('customJS')
var map = L.map('land-access-map', {
    center: [-9.5, 122],
    zoomSnap: 0.25,
    zoom: 7.5,
});

// baseLayer
var esri = L.esri.basemapLayer('Topographic');
var osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; <a href="https://www.opensteetmap.org/copyright">OpenStreetMap</a> contributors'
});
esri.addTo(map);
osm.addTo(map);

{{-- var geo = L.geoJson({features:[]}, {
    onEachFeature: function (f, l) {
        var out = [];
        if (f.properties) {
            for (var key in f.properties) {
                out.push(key+": "+f.properties[key]);
            }
            l.bindPopup(out.join("<br>"));
        }
    }
}).addTo(map);

shp('{{ asset('shp-files') }}/NTT_kabupaten').then(function(data) {
    geo.addData(data)
}); --}}
{{-- shp('{{ asset('shp-files') }}/DAS_NTT').then(function(data) {
    geo.addData(data)
}); --}}

var NTT_kabOption = [];
var NTT_kab = L.layerGroup();
shp('{{ asset('shp-files') }}/NTT_kabupaten').then(function(data) {
    console.log(data);
    L.geoJson(data, {
        onEachFeature: function (feature, layer) {
            area = (turf.area(feature)/1000000).toFixed(2);
            bbox = turf.bbox(feature);
            layer.bindPopup(`${feature.properties.NAMOBJ}<br><b>Luas: </b> ${area} km<sup>2</sup>`);
            NTT_kab.addLayer(layer);
            NTT_kabOption[`${feature.properties.NAMOBJ}`] = [bbox[1],bbox[0],bbox[3],bbox[2]];
        }
    });
});
NTT_kab.addTo(map);

var NTT_PIAPS = L.layerGroup();
shp('{{ asset('shp-files') }}/PIAPS').then(function(data) {
    L.geoJson(data, {
        style: function(feature) {
            return {
                fillOpacity: 0.5, 
                weight: 3, 
                opacity: 0.5,
                color: 'green',
                dashArray: '20 10',
                lineCap: 'square'
            };
        },
        onEachFeature: function (feature, layer) {
            var out = [];
            if (feature.properties) {
                for (var key in feature.properties) {
                    out.push(key+": "+feature.properties[key]);
                }
                layer.bindPopup(out.join("<br>"));
                NTT_PIAPS.addLayer(layer);
            }
        }
    })
});
NTT_PIAPS.addTo(map);

baseLayer = {
    'OSM': osm,
    'ESRI': esri
}

otherLayers = {
    'Kabupaten NTT': NTT_kab,
    'PIAPS NTT': NTT_PIAPS
}

L.control.layers(baseLayer, otherLayers, { position: 'bottomleft' }).addTo(map);

setTimeout(function(){ 
    opt = '';
    Object.keys(NTT_kabOption).sort().forEach(key => {
        opt += '<div><input type="radio" name="region" onclick="showMap(&quot;'+key+'&quot;)"> '+key+'</div>';
    });
    $("#list-region").html(opt);        
}, 2000);
@stop