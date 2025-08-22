<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('leaflet/dist/leaflet.css') }}"/>
    <link rel="stylesheet" href="{{ asset('leaflet-geoman-free/dist/leaflet-geoman.css') }}" />
    <title>Interactive Map</title>
    <style>
        * { margin: 0; padding: 0; }
        #map { height: 500px; }
        .locate-active { fill: red; }
        .located-animation { width: 17px; height: 17px; border: 1px solid #fff; border-radius: 50%; background: #2a93ee; animation: border-pulse 2s infinite; }
    </style>
</head>
<body>
    <div>
        <div id="map"></div>
        <input type="hidden" id="hdn_geojson" name="hdn_geojson">
    </div>
</body>
<script src="{{ asset('adminlte') }}/plugins/jquery/jquery.min.js"></script>
<script src="{{ asset('leaflet/dist/leaflet.js') }}"></script>
{{-- <script src="https://cdn.polyfill.io/v2/polyfill.min.js?features=Promise"></script> --}}
<script src="{{ asset('leaflet-geoman-free/dist/leaflet-geoman.min.js') }}"></script>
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
        zoomControl: false,
    });

    // baseLayer
    var osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.opensteetmap.org/copyright">OpenStreetMap</a> contributors'
    });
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
    var optionsbing = {
        bingMapsKey: 'AuhiCJHlGzhg93IqUH_oCpl_-ZUrIE6SPftlyGYUvr9Amx5nzA-WqGcPquyFZl4L',
        imagerySet: 'AerialWithLabelsOnDemand'
    }
    var bingmap = L.tileLayer.bing(optionsbing).addTo(map);

    @if (app('request')->input('r') && app('request')->input('param'))
        var Regional = L.layerGroup();
        var Shp = L.layerGroup();
        var Intersection = L.layerGroup();
        var result = [];
        var idx = 0;
        region = function() {
            var data;
            $.ajax({ url: '/shpfile/load/{{ $regional->id }}', type: 'GET', dataType: 'json', async: false, success: function(data) { ret = data; } });
            return ret;
        }();
        shp = function() {
            var data;
            $.ajax({ url: '/shpfile/load/{{ $map->id }}/{{ app('request')->input('param') }}', type: 'GET', dataType: 'json', async: false, success: function(data) { ret = data; } });
            return ret;
        }();
        L.geoJson(region, {
            @if (app('request')->input('r') && app('request')->input('r') != 'all')
            filter: function(feature, layer) {
                return feature.properties.namobj == '{{ urldecode(app('request')->input('r')) }}'
            },
            @endif
            style: styleRegional,
            onEachFeature: function(feature, layer) {
                bbox = turf.bbox(feature);
                var out = [];
                for (var key in feature.properties) {
                    out.push(key+": "+feature.properties[key]);
                }
                layer.bindPopup(out.join("<br>"));
                area_region = feature.geometry;
                txt_region = feature.properties.namobj;
                L.geoJson(shp, {
                    style: styleMaps,
                    onEachFeature: function(feature, layer) {
                        var out = [];
                        for (var key in feature.properties) {
                            out.push(key+": "+feature.properties[key]);
                        }
                        layer.bindPopup(out.join("<br>"));
                        Shp.addLayer(layer);
                        area_map = feature.geometry;
                        var intersection = turf.intersect(area_region, area_map);
                        if (intersection !== null) {
                            idx++;
                            L.geoJson(intersection, {
                                style: styleIntersection,
                                onEachFeature: function(feature, layer) {
                                    area = (turf.area(feature)/10000).toFixed(2);
                                    layer.bindPopup(idx + ". Daerah "+txt_region+"<br>Luas wilayah: "+area+" ha");
                                    result.push(idx + ". Daerah "+txt_region+". Luas wilayah: "+area+" ha");
                                    Intersection.addLayer(layer);
                                }
                            });
                        }
                    }
                });
                Regional.addLayer(layer);
            }
        });
        @if (app('request')->input('r') && app('request')->input('r') == 'all') bbox = turf.bbox(region); @endif
        map.fitBounds([[bbox[1],bbox[0]],[[bbox[3],bbox[2]]]]);
        Regional.addTo(map);
        Shp.addTo(map);
        Intersection.addTo(map);
        if (result.length) txt_result = result.join('<br>');
            else txt_result = '{{ __('Tidak ada wilayah yang sesuai dengan kriteria') }}';
        $('#txt_result', window.parent.document).html(txt_result);
    @elseif (app('request')->input('i'))
        var Regional = L.layerGroup();
        var Input = L.layerGroup();
        // region = function() {
        //     var data;
        //     $.ajax({ url: '/shpfile/load/{{ $regional->id }}', type: 'GET', dataType: 'json', async: false, success: function(data) { ret = data; } });
        //     return ret;
        // }();
        input = JSON.parse(atob('{{ app('request')->input('i') }}'));
        // var region_input = turf.bboxPolygon(turf.bbox(input));
        region = function() {
            var data;
            $.ajax({ url: '/shpfile/load2/{{ $regional->id }}/{{ app('request')->input('i') }}', type: 'GET', dataType: 'json', async: false, success: function(data) { ret = data; } });
            return ret;
        }();
        lstFieldsRegional = '{{ $regional->selected_fields }}';
        // L.geoJson(input, {
        //     style: styleMaps,
        //     onEachFeature: function(feature, layer) {
        //         Input.addLayer(layer);
        //         area_input = feature.geometry;
        //         L.geoJson(region, {
        //             style: styleRegional,
        //             onEachFeature: function(feature, layer) {
        //                 area_region = feature.geometry;
        //                 var intersection = turf.intersect(area_input, area_region);
        //                 if (intersection !== null) {
        //                     var out = [];
        //                     for (var key in feature.properties) {
        //                         out.push(key+": "+feature.properties[key]);
        //                         if (key == 'skema_ps' && feature.properties[key] != '-')
        //                             out.push('kuesioner: <a href="#" onclick="openKuesioner(\'' + btoa(feature.properties['kdprov']+'-'+feature.properties['kdkab']+'-'+feature.properties['kdkec']+'-'+feature.properties['kddesa']) + '\')">Klik</a>');
        //                     }
        //                     layer.bindPopup(out.join("<br>"));
        //                     Regional.addLayer(layer);
        //                     region_input = turf.union(region_input, area_region);
        //                 }
        //             }
        //         });
        //     }
        // });
        L.geoJson(input, {
            style: styleMaps,
            onEachFeature: function(feature, layer) {
                Input.addLayer(layer);
            }
        });
        if (region.features) {
            L.geoJson(region, {
                style: styleRegional,
                onEachFeature: function(feature, layer) {
                    var out = [];
                    for (var key in feature.properties) {
                        if (lstFieldsRegional.includes(key))
                            out.push(key+": "+feature.properties[key]);
                        if (key == 'skema_ps' && feature.properties[key] != '-')
                            out.push('kuesioner: <a href="#" onclick="openKuesioner(\'' + btoa(feature.properties['kdprov']+'-'+feature.properties['kdkab']+'-'+feature.properties['kdkec']+'-'+feature.properties['kddesa']) + '\')">Klik</a>');
                    }
                    layer.bindPopup(out.join('<br>'));
                    Regional.addLayer(layer);
                }
            })
            // bbox = turf.bbox(region_input);
            bbox = turf.bbox(region);
            map.fitBounds([[bbox[1],bbox[0]],[[bbox[3],bbox[2]]]]);
        }
        Input.addTo(map);
        Regional.addTo(map);
    @else
        // var Regional = L.layerGroup();
        // // lstFieldsRegional = '{{ $regional->selected_fields }}';
        // $.getJSON('/shpfile/load/{{ $regional->id }}', function(data) {
        //     L.geoJson(data, {
        //         @if (app('request')->input('r') && app('request')->input('r') != 'all')
        //         filter: function(feature, layer) {
        //             return feature.properties.namobj == '{{ urldecode(app('request')->input('r')) }}'
        //         },
        //         @endif
        //         style: styleRegional,
        //         onEachFeature: function(feature, layer) {
        //             var out = [];
        //             for (var key in feature.properties) {
        //                 // if (lstFieldsRegional.includes(key))
        //                     out.push(key+": "+feature.properties[key]);
        //                     if (key == 'skema_ps' && feature.properties[key] != '-')
        //                         out.push('kuesioner: <a href="#" onclick="openKuesioner(\'' + btoa(feature.properties['kdprov']+'-'+feature.properties['kdkab']+'-'+feature.properties['kdkec']+'-'+feature.properties['kddesa']) + '\')">Klik</a>');
        //             }
        //             layer.bindPopup(out.join("<br>"));
        //             Regional.addLayer(layer);
        //         }
        //     });
        //     bbox = turf.bbox(data);
        //     map.fitBounds([[bbox[1],bbox[0]],[[bbox[3],bbox[2]]]]);
        // });
        // // Regional.addTo(map);
    @endif
    baseMaps = {
        'OpenStreetMap': osm,
        'Google Maps': gmap,
        'ESRI NatGeo World Map': Esri_NatGeoWorldMap,
        'ESRI DeLorme': Esri_DeLorme,
        'Bing': bingmap,
    }
    otherLayers = {
        @if (app('request')->input('r') && app('request')->input('param'))
        'Kabupaten': Regional,
        'Sebaran Lahan': Shp,
        'Hasil Irisan': Intersection,
        @elseif (app('request')->input('i'))
        'Regional': Regional,
        'Input Pengguna': Input,
        @endif
    }
    L.control.layers(baseMaps, otherLayers, { position: 'bottomright' }).addTo(map);

    L.control.zoom({ position: 'topright' }).addTo(map);

    // leaflet.pm
    // enabled only when iframe is loaded without any input params
    @if (!app('request')->input('i'))
    // reference: https://github.com/tomickigrzegorz/leaflet-examples/tree/master/docs/66.leaflet-geoman
    const options = {
        position: 'topleft',
        drawMarker: true,
        drawPolygon: true,
        drawPolyline: true,
        drawCircle: true,
        drawCircleMarker: false,
        drawText: false,
        editPolygon: true,
        deleteLayer: true,
    };

    // add leaflet.pm controls to the map
    map.pm.addControls(options);

    map.pm.setGlobalOptions({ templineStyle: { color: '#28a745' }, hintlineStyle: { color: '#28a745' } });

    map.pm.setPathOptions({ color: 'orange', fillColor: 'green', fillOpacity: 0.3 });

    function makeLayer(feature) {
        // console.log(feature);
        coords = `${feature.geometry.coordinates}`;
        return coords;
    }

    function setLayer(layer) {
        if (layer.options.radius) {
            layer2 = L.PM.Utils.circleToPolygon(layer, 10);
            var feature = layer2.toGeoJSON();
        } else var feature = layer.toGeoJSON();
        var coords = makeLayer(feature);
        layer.bindPopup(coords+'<br><a href="#" onclick="processLayer()">Proses</a>');
        $('#hdn_geojson').val(JSON.stringify(feature));
    }

    // get array of all available shapes
    map.pm.Draw.getShapes();

    // disable drawing mode
    map.pm.disableDraw("Polygon");

    // listen to when drawing mode gets enabled
    map.on("pm:drawstart", function (e) {
        // console.log(e);
    });

    // listen to when drawing mode gets disabled
    map.on("pm:drawend", function (e) {
        // console.log(e);
    });

    // listen to when a new layer is created
    map.on("pm:create", function (e) {
        // console.log(e);
        var layer = e.layer;
        setLayer(layer);

        // listen to changes on the new layer
        e.layer.on("pm:edit", function (x) {
            console.log("edit", x);
            setLayer(e.layer);
        });
    });

    // my location
    // ref: https://tomickigrzegorz.github.io/leaflet-examples/#49.location-button
    const customControl = L.Control.extend({
        options: {
            position: 'topleft',
            className: 'locate-button leaflet-bar',
            html: '<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" style="width: 30px; height: 30px;"><path d="M0 0h24v24H0z" fill="yellow"/><path d="M12 8c-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4-1.79-4-4-4zm8.94 3A8.994 8.994 0 0 0 13 3.06V1h-2v2.06A8.994 8.994 0 0 0 3.06 11H1v2h2.06A8.994 8.994 0 0 0 11 20.94V23h2v-2.06A8.994 8.994 0 0 0 20.94 13H23v-2h-2.06zM12 19c-3.87 0-7-3.13-7-7s3.13-7 7-7 7 3.13 7 7-3.13 7-7 7z"/></svg>',
            style: 'display: flex; cursor: pointer; justify-content: center; font-size: 2rem;',
        },
        onAdd: function (map) {
            this._map = map;
            const button = L.DomUtil.create('div');
            L.DomEvent.disableClickPropagation(button);
            button.title = 'Locate';
            button.innerHTML = this.options.html;
            button.className = this.options.className;
            button.setAttribute("style", this.options.style);
            L.DomEvent.on(button, "click", this._clicked, this);
            return button;
        },
        _clicked: function (e) {
            L.DomEvent.stopPropagation(e);
            this._checkLocate();
            return;
        },
        _checkLocate: function () {
            return this._locateMap();
        },
        _locateMap: function () {
            const locateActive = document.querySelector('.locate-button');
            const locate = locateActive.classList.contains('locate-active');
            locateActive.classList[locate ? 'remove' : 'add']('locate-active');
            if (locate) {
                this.removeLocate();
                this._map.stopLocate();
                return;
            }
            this._map.on('locationfound', this.onLocationFound, this);
            this._map.on('locationerror', this.onLocationError, this);
            this._map.locate({ setView: true, enableHighAccuracy: true });
        },
        onLocationFound: function (e) {
            this.addCircle(e).addTo(this.featureGroup()).addTo(map);
            this.addMarker(e).addTo(this.featureGroup()).addTo(map);
            var geojson = {
                "type":"Feature","properties":{},"geometry":{"type":"Point","coordinates":[e.longitude,e.latitude]}
            };
            $('#hdn_geojson').val(JSON.stringify(geojson));
            $('.description.leaflet-control').remove();
        },
        onLocationError: function (e) {
            this.addLegend('Location access denied.');
        },
        featureGroup: function() {
            return new L.FeatureGroup();
        },
        addLegend: function (text) {
            const checkIfDescriptionExist = document.querySelector('.description');
            if (checkIfDescriptionExist) {
                checkIfDescriptionExist.textContent = text;
                return;
            }
            const legend = L.control({ position: 'bottomleft' });
            legend.onAdd = function () {
                let div = L.DomUtil.create('div', 'description');
                div.setAttribute("style", "background-color: lightgray; padding: 0 5px;")
                L.DomEvent.disableClickPropagation(div);
                const textInfo = text;
                div.insertAdjacentHTML('beforeend', textInfo);
                return div;
            };
            legend.addTo(this._map);
        },
        addCircle: function ({ accuracy, latitude, longitude }) {
            return L.circle([latitude, longitude], accuracy/2, {
                className: 'circle-test',
                weight: 2,
                stroke: false,
                fillColor: '#136aec',
                fillOpacity: 0.15,
            });
        },
        addMarker: function ({ latitude, longitude }) {
            coords = longitude+', '+latitude;
            return L.marker([latitude, longitude], {
                icon: L.divIcon({
                    className: 'located-animation',
                    iconSize: L.point(17,17),
                    popupAnchor: [0, -15],
                }),
            }).bindPopup(coords+'<br><a href="#" onclick="processLayer()">Proses</a>');
        },
        removeLocate: function () {
            this._map.eachLayer(function (layer) {
                if (layer instanceof L.Marker) {
                    const { icon } = layer.options;
                    if (icon?.options.className === 'located-animation') {
                        map.removeLayer(layer);
                    }
                }
                if (layer instanceof L.Circle) {
                    if (layer.options.className === 'circle-test') {
                        map.removeLayer(layer);
                    }
                }
            });
        },
    });

    map.addControl(new customControl());
    @endif

}, 3000);
</script>    