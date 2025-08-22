<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css" integrity="sha256-kLaT2GOSpHechhsozzB+flnD+zUyjE2LlfWPgU04xyI=" crossorigin=""/>
    <title>Interactive Map</title>
    <style>
        * { margin: 0; padding: 0; }
        #map { height: 500px; }
    </style>
</head>
<body>
    <div><div id="map"></div></div>
</body>
<script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js" integrity="sha256-WBkoXOwTeyKclOHuWtc+i2uENFpDZ9YPdf5Hf+D7ewM=" crossorigin=""></script>
<script src="https://unpkg.com/shpjs@latest/dist/shp.js"></script>
<script src='https://unpkg.com/@turf/turf@6/turf.min.js'></script>
<script>
var map = L.map('map', {
    center: [-9.5, 122],
    zoomSnap: 0.25,
    zoom: 7.5,
});

// baseLayer
var osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; <a href="https://www.opensteetmap.org/copyright">OpenStreetMap</a> contributors'
});
osm.addTo(map);

function styleNTTKab(feature) {
    return {
        fillOpacity: 0.2, 
        opacity: 0.5,
        weight: 3,
        color: '#3388ff',
    };
}

function styleNTTPIAPS(feature) {
    return {
        fillOpacity: 0.5, 
        weight: 3, 
        opacity: 0.5,
        color: 'green',
        dashArray: '20 10',
        lineCap: 'square'
    };
}

function styleNTTPIAPSIntersection(feature) {
    return {
        fillOpacity: 0.5, 
        weight: 3, 
        opacity: 0.5,
        color: 'red',
        dashArray: '20 10',
        lineCap: 'square'
    };
}

var NTT_kab = L.layerGroup();
shp('{{ asset('shp-files') }}/NTT_kabupaten').then(function(data) {
    L.geoJson(data, {
        @if (app('request')->input('r'))
        filter: function (feature, layer) {
            return feature.properties.NAMOBJ == '{{ urldecode(app('request')->input('r')) }}'
        },
        @endif
        style: styleNTTKab,
        onEachFeature: function (feature, layer) {
            area = (turf.area(feature)/1000000).toFixed(2);
            bbox = turf.bbox(feature);
            layer.bindPopup(`${feature.properties.NAMOBJ}<br><b>Luas: </b> ${area} km<sup>2</sup>`);
            @if (app('request')->input('do'))
            map.fitBounds([[bbox[1],bbox[0]],[[bbox[3],bbox[2]]]]);
            @endif
            NTT_kab.addLayer(layer);
        }
    });
});
NTT_kab.addTo(map);

@php $layerParam = explode(',', app('request')->input('l')); @endphp
@foreach ($layerParam as $l)    
    @if (strpos($l,'piaps') > -1)
    @php $l2 = explode('|', $l) @endphp
    var NTT_PIAPS = L.layerGroup();
    shp('{{ asset('shp-files') }}/PIAPS').then(function(data) {
        L.geoJson(data, {
            @if ($l2[1])
            filter: function (feature, layer) {
                return feature.properties.Name_new == '{{ urldecode($l2[1]) }}'
            },
            @endif
            style: styleNTTPIAPS,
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
    @endif
@endforeach

@if (app('request')->input('l') && app('request')->input('do'))
layer_diffpiaps = L.layerGroup();
NTT_kab.on('data:loaded', function() {
    console.log('anu');
    var turfLine = NTT_kab.toGeoJSON();
    console.log(turfLine);
    var buffered_kab = turf.polygon(turfLine);
    var i=0;
    var unionfeature_kab;
    turf.featureEach(buffered_kab, function (currentFeature1, featureIndex) {
        i++;
        if (i == 1) unionfeature_kab = currentFeature1;
        else unionfeature_kab = turf.union(unionfeature_kab, currentFeature1);
    });
    console.log(unionfeature_kab);

    NTT_PIAPS.on('data:loaded', function() {
        var turfLine = NTT_PIAPS.toGeoJSON();
        var buffered_piaps = turf.polygon(turfLine);
        var i=0;
        var unionfeature_piaps;
        turf.featureEach(buffered_piaps, function (currentFeature1, featureIndex) {
            i++;
            if (i == 1) unionfeature_piaps = currentFeature1;
            else unionfeature_piaps = turf.union(unionfeature_piaps, currentFeature1);
        });
    });

    // var diff_piaps = turf.difference(unionfeature_piaps, unionfeature_kab);
    var diff_piaps = turf.difference(unionfeature_kab, unionfeature_piaps);
    L.geoJson(diff_piaps, {style: styleNTTPIAPSIntersection, onEachFeature: function (feature, layer) { layer_diffpiaps.addLayer(layer) }});
});
layer_diffpiaps.addTo(map);
@endif

baseLayer = {
    'OSM': osm,
}
otherLayers = {
    'Kabupaten NTT': NTT_kab,
    @if (strpos(app('request')->input('l'),'piaps') > -1) 'PIAPS NTT': NTT_PIAPS, @endif
    @if (app('request')->input('do')) 'Hasil Irisan PIAPS': layer_diffpiaps, @endif
}
L.control.layers(baseLayer, otherLayers, { position: 'bottomleft' }).addTo(map);
</script>
</html>
