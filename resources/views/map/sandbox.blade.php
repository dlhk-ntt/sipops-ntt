@extends('partials.template')

@section('customCSSLibrary')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css" integrity="sha256-kLaT2GOSpHechhsozzB+flnD+zUyjE2LlfWPgU04xyI=" crossorigin=""/>
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.4.1/dist/MarkerCluster.css"/>
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.4.1/dist/MarkerCluster.Default.css"/>
@stop

@section('menu_content')
<div class="row">
    <div id="map-filter" class="col-2" style="height: 500px; overflow-y: scroll;">
        <span>Filter</span>
        <ul style="list-style-type: none; margin: 0; padding: 0;">
            <li><input type="checkbox" name="kabkota" onclick="showLayer(this)"> Kabupaten Kota</li>
            <li><input type="checkbox" name="kabkotadb" onclick="showLayer(this)"> Kabupaten Kota (Database)</li>
            <li><input type="checkbox" name="konservasialam" onclick="showLayer(this)"> Konservasi Alam</li>
            <li><input type="checkbox" name="layer1" onclick="showLayer(this)"> Layer 1</li>
            <li><input type="checkbox" name="layer2" onclick="showLayer(this)"> Layer 2</li>
            <li><input type="checkbox" name="layer3" onclick="showLayer(this)"> Layer 3</li>
        </ul>
    </div>
    <div id="interactive-map" class="col-10"></div>
</div>
@stop

@section('customJSLibrary')
<script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js" integrity="sha256-WBkoXOwTeyKclOHuWtc+i2uENFpDZ9YPdf5Hf+D7ewM=" crossorigin=""></script>
<script src="https://unpkg.com/esri-leaflet@3.0.9/dist/esri-leaflet.js" integrity="sha512-ntXnfredM79RvwdpzwKAzGZpWMs4KC2Qn0DE8zfRyVUor/oWRd4bX9D18z8mUZqHlqVvpei0/E9ZIXMMM1fR5A==" crossorigin=""></script>
<script src="https://unpkg.com/leaflet.markercluster@1.4.1/dist/leaflet.markercluster.js"></script>
@stop

@section('customJS')
// base area
var map = L.map('interactive-map', {
    center: [-9.5, 122],
    zoomSnap: 0.25,
    zoom: 7.5,
});

// tileLayer openstreetmap
var tiles = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
}).addTo(map);

// basemapLayer ESRI
{{-- L.esri.basemapLayer('Topography').addTo(map); --}}
{{-- const basemapEnum = "ArcGIS:Navigation";
L.esri.Vector.vectorBasemapLayer(basemapEnum, {}).addTo(map); --}}

// icon kota kabupaten
var cityIcon = L.icon({
    iconUrl:      '{{ asset('img') }}/office-building.png',
    iconSize:     [30, 30],
    popupAnchor:  [-3, -30]
});
// icon kabupaten kota database
var cityDBIcon = L.icon({
    iconUrl:      '{{ asset('img') }}/group-2.png',
    iconSize:     [30, 30],
    popupAnchor:  [-3, -30]
});
// icon konservasi alam
var natureIcon = L.icon({
    iconUrl:      '{{ asset('img') }}/forest2.png',
    iconSize:     [30, 30],
    popupAnchor:  [-3, -30]
});

var layers = [];
// dummy geojson
// dummy layer 1
{{-- var layer1 = L.markerClusterGroup(); --}}
var layer1 = L.layerGroup();
$.getJSON('{{ asset('dummy-geojson') }}/dummy-layer1.geojson', function (json) {
    geoLayer = L.geoJSON(json, {
        style: function(feature) {
            return {
                fillOpacity: 0.5, 
                weight: 3, 
                opacity: 0.5,
                color: 'blue',
                dashArray: '20 10',
                lineCap: 'square'
            };
        },
        onEachFeature: function(feature, layer) {
            var iconLabel = L.divIcon({
                className: 'label-geojson',
                html: '<b>'+feature.properties.Nama+'</b>',
                iconSize: [100, 20]
            });
            {{-- L.marker(layer.getBounds().getCenter(),{icon:iconLabel}).addTo(map); --}}
            L.marker(layer.getBounds().getCenter(),{icon:iconLabel}).addTo(layer1);
            {{-- layer.addTo(map); --}}
            layer1.addLayer(layer);
        }
    });
});
layers["layer1"] = layer1;
// dummy layer 2
{{-- var layer2 = L.markerClusterGroup(); --}}
var layer2 = L.layerGroup();
$.getJSON('{{ asset('dummy-geojson') }}/dummy-layer2.geojson', function (json) {
    geoLayer = L.geoJSON(json, {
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
        onEachFeature: function(feature, layer) {
            var iconLabel = L.divIcon({
                className: 'label-geojson',
                html: '<b>'+feature.properties.Nama+'</b>',
                iconSize: [100, 20]
            });
            {{-- L.marker(layer.getBounds().getCenter(),{icon:iconLabel}).addTo(map); --}}
            L.marker(layer.getBounds().getCenter(),{icon:iconLabel}).addTo(layer2);
            {{-- layer.addTo(map); --}}
            layer2.addLayer(layer);
        }
    });
});
layers["layer2"] = layer2;
// dummy layer 3
{{-- var layer3 = L.markerClusterGroup(); --}}
var layer3 = L.layerGroup();
$.getJSON('{{ asset('dummy-geojson') }}/dummy-layer3.geojson', function (json) {
    geoLayer = L.geoJSON(json, {
        style: function(feature) {
            return {
                fillOpacity: 0.5, 
                weight: 3, 
                opacity: 0.5,
                color: 'red',
                dashArray: '20 10',
                lineCap: 'square'
            };
        },
        onEachFeature: function(feature, layer) {
            var iconLabel = L.divIcon({
                className: 'label-geojson',
                html: '<b>'+feature.properties.Nama+'</b>',
                iconSize: [100, 20]
            });
            {{-- L.marker(layer.getBounds().getCenter(),{icon:iconLabel}).addTo(map); --}}
            L.marker(layer.getBounds().getCenter(),{icon:iconLabel}).addTo(layer3);
            {{-- layer.addTo(map); --}}
            layer3.addLayer(layer);
        }
    });
});
layers["layer3"] = layer3;
// marker kabupaten kota
{{-- var layer_kabkota = L.markerClusterGroup(); --}}
var layer_kabkota = L.layerGroup();
$.getJSON('{{ asset('dummy-geojson') }}/ntt-kabkota.geojson', function (json) {
    L.geoJSON(json, {
        pointToLayer: function(feature, latlng) {
            return L.marker(latlng, {icon:cityIcon});
        },
        onEachFeature: function(feature, layer) {
            layer.bindPopup(feature.properties.Nama);
            layer_kabkota.addLayer(layer);
        }
    {{-- }).addTo(map); --}}
    });
});
layers["kabkota"] = layer_kabkota;
// marker kabupaten kota database
var layer_kabkotadb = L.layerGroup();
$.getJSON('/kabkota/json', function (data) {
    $.each(data, function(index) {
        layer = L.marker([parseFloat(data[index].capital_lat),parseFloat(data[index].capital_long)], {icon:cityDBIcon});
        layer.bindPopup(data[index].name+'<br>'+data[index].capital);
        layer_kabkotadb.addLayer(layer);
    });
});
layers["kabkotadb"] = layer_kabkotadb;
// marker konservasi alam
{{-- var layer_konservasialam = L.markerClusterGroup(); --}}
var layer_konservasialam = L.layerGroup();
$.getJSON('{{ asset('dummy-geojson') }}/ntt-konservasialam.geojson', function (json) {
    L.geoJSON(json, {
        pointToLayer: function(feature, latlng) {
            return L.marker(latlng, {icon:natureIcon});
        },
        onEachFeature: function(feature, layer) {
            layer.bindPopup(feature.properties.Nama);
            layer_konservasialam.addLayer(layer);
        }
    {{-- }).addTo(map); --}}
    });
});
layers["konservasialam"] = layer_konservasialam;

// legend
var legend = L.control({position: 'bottomleft'});
legend.onAdd = function (map) {
    var div = L.DomUtil.create('div', 'map-legend');
    div.innerHTML = 'Keterangan';
    div.innerHTML += '<div class="legend-item"><img width="20" height="23" src="{{ asset('img') }}/office-building.png"><span>Kabupaten Kota</span></span><br>';
    div.innerHTML += '<div class="legend-item"><img width="20" height="23" src="{{ asset('img') }}/group-2.png"><span>Kabupaten Kota (Database)</span></span><br>';
    div.innerHTML += '<div class="legend-item"><img width="20" height="23" src="{{ asset('img') }}/forest2.png"><span>Konservasi Alam</span></span><br>';
    div.innerHTML += '<div class="legend-item"><i style="background: blue"></i><span>Layer 1</span></span><br>';
    div.innerHTML += '<div class="legend-item"><i style="background: green"></i><span>Layer 2</span></span><br>';
    div.innerHTML += '<div class="legend-item"><i style="background: red"></i><span>Layer 3</span></span><br>';
    return div;
};
legend.addTo(map);

function showLayer(chk) {
    if (chk.checked) map.addLayer(layers[chk.name]);
    else map.removeLayer(layers[chk.name]);
}

@stop