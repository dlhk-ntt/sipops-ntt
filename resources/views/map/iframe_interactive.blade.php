<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('leaflet/dist/leaflet.css') }}"/>
    <title>Interactive Map</title>
    <style>
        * { margin: 0; padding: 0; }
        #map { height: 500px; }
    </style>
</head>
<body>
    <div><div id="map"></div></div>
</body>
<script src="{{ asset('adminlte') }}/plugins/jquery/jquery.min.js"></script>
<script src="{{ asset('leaflet/dist/leaflet.js') }}"></script>
{{-- <script src="https://cdn.polyfill.io/v2/polyfill.min.js?features=Promise"></script> --}}
<script src='{{ asset('turf/turf.min.js') }}'></script>
<script src='{{ asset('leaflet-bing-layer/leaflet-bing-layer.min.js') }}'></script>
<script src='{{ asset('scripts/Bing.js') }}'></script>
<script src='{{ asset('scripts/map_styles.js') }}'></script>
<script>
setTimeout(() => {
    var map = L.map('map', {
        center: [-9.5, 122],
        zoomSnap: 0.25,
        zoom: 7.5,
    });

    // baseLayer
    var osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map); 
    // osm.addTo(map);
    var gmap = L.tileLayer('http://{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
        subdomains:['mt0','mt1','mt2','mt3'],
        attribution: 'Imagery © <a href="http://maps.google.com">Google</a>'
    });
    var Esri_NatGeoWorldMap = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/NatGeo_World_Map/MapServer/tile/{z}/{y}/{x}', {
        attribution: 'Tiles &copy; Esri &mdash; National Geographic, Esri, DeLorme, NAVTEQ, UNEP-WCMC, USGS, NASA, ESA, METI, NRCAN, GEBCO, NOAA, iPC',
        maxZoom: 16
    });
    var Esri_DeLorme = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Specialty/DeLorme_World_Base_Map/MapServer/tile/{z}/{y}/{x}', {
        attribution: 'Tiles &copy; Esri &mdash; Copyright: &copy;2012 DeLorme',
        minZoom: 1,
        maxZoom: 11
    });
    var options = {
        bingMapsKey: 'AuhiCJHlGzhg93IqUH_oCpl_-ZUrIE6SPftlyGYUvr9Amx5nzA-WqGcPquyFZl4L',
        imagerySet: 'AerialWithLabelsOnDemand'
    }
    var bingmap = L.tileLayer.bing(options) //.addTo(map);

    var Regional = L.layerGroup();
    var RegionalName = '';
    var Layers = [];
    var LayerNames = [];
    $.getJSON('/shpfile-in/load/{{ $regional->id }}', function(data) {
        L.geoJson(data, {
            style: styleRegional,
            onEachFeature: function(feature, layer) {
                var out = [];
                for (var key in feature.properties) {
                    out.push(key+": "+feature.properties[key]);
                }
                layer.bindPopup(out.join("<br>"));
                Regional.addLayer(layer);
            }
        });
        bbox = turf.bbox(data);
        map.fitBounds([[bbox[1],bbox[0]],[[bbox[3],bbox[2]]]]);
    });
    RegionalName = function() {
        var data;
        $.ajax({ url: '/shpfile-in/name/{{ $regional->id }}', type: 'GET', dataType: 'json', async: false, success: function(data) { ret = data; } });
        return parseInteractiveMapName(ret);
    }();
    Regional.addTo(map);
    @if (app('request')->input('f'))
    fitur = '{{ app('request')->input('f') }}'.split('.');
    // console.log(fitur);
    $(fitur).each(function(idx, elm) {
        // console.log(idx+'---'+elm);
        elm = elm.split(',');
        Layers[idx] = L.layerGroup();
        $.getJSON('/shpfile-in/load/' + elm[0], function(data) {
            L.geoJson(data, {
                pointToLayer: function(feature, latlng) {
                    return L.marker(latlng, { icon: iconPoint[elm[1]] });
                },
                style: styleLeaflet(feature, elm[1]),
                onEachFeature: function(feature, layer) {
                    var out = [];
                    for (var key in feature.properties) {
                        out.push(key+": "+feature.properties[key]);
                    }
                    layer.bindPopup(out.join("<br>"));
                    Layers[idx].addLayer(layer);
                }
            });
        });
        Layers[idx].addTo(map);
        LayerNames[idx] = function() {
            var data;
            $.ajax({ url: '/shpfile-in/name/' + elm[0], type: 'GET', dataType: 'json', async: false, success: function(data) { ret = data; } });
            return parseInteractiveMapName(ret);
        }();
    });
    @endif
    baseMaps = {
        'OpenStreetMap': osm,
        'Google Maps': gmap,
        'ESRI NatGeo World Map': Esri_NatGeoWorldMap,
        'ESRI DeLorme': Esri_DeLorme,
        'Bing': bingmap,
    }
    otherLayers = {};
    otherLayers[RegionalName] = Regional;
    if (typeof Layers !== 'undefined') {
        $(Layers).each(function(idx, elm) {
            otherLayers[LayerNames[idx]] = elm;
        })
    }
    L.control.layers(baseMaps, otherLayers, { position: 'bottomright' }).addTo(map);
}, 1000);
</script>    