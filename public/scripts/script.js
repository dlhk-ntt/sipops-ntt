function openSetting() { window.open("/admin", "_blank", "width=1200,height=700"); }

function openValidation(id) { window.open("/admin/validation/" + id, "_blank", "width=1200,height=700"); }

function openInbox(id) { window.open("/admin/inbox/" + id, "_blank", "width=1200,height=700"); }

function toggleDetail(what, id) {
    if ($("#tr_" + id).css("display") == "none") {
        $("#chevron_" + id).html('<i class="fa fa-chevron-circle-up"></i>');
        if ($("#td_" + id).html() == "-")
            $.ajax({
                url: '/' + what + '/' + id + '/detail',
                type: "GET",
                cache: false,
                success: function (response) {
                    res = [];
                    $.each(response.data, function(f, v) {
                        f2 = f.split("_");
                        for (i=0; i<f2.length; i++) {
                            f2[i] = f2[i][0].toUpperCase() + f2[i].substr(1);
                        }
                        res.push(f2.join(' ') + ": " + v);
                    })
                    $("#td_" + id).html(res.join("<br>"));
                }
            });
    } else $("#chevron_" + id).html('<i class="fa fa-chevron-circle-down"></i>');
    $("#tr_" + id).fadeToggle();
}

function toggleValidationDetail() {
    if ($("#validation-detail").css("display") == "none")
        $("#chevron-validation").html('<i class="fa fa-chevron-circle-up"></i>');
    else $("#chevron-validation").html('<i class="fa fa-chevron-circle-down"></i>');
    $("#validation-detail").slideToggle();
}

function showCategory() {
    if ($("#sel_category").val() != "-") window.location = "/article/category/" + $("#sel_category").val();
}

function generateSlug(obj, target) {
    str = obj.value;
    slug = str.replace(/[^a-zA-Z0-9 \-_]/g, '').replaceAll(' ', '-').toLowerCase();
    $("#" + target).val(slug);
}

function downloadTabularTemplate(id) { window.location = "/admin/tabular/" + id + "/gettemplate"; }

function cntNotification() {
    $.ajax({
        url: '/notification/cnt',
        type: 'GET',
        cache: false,
        success: function (result) {
            if (result > 0) {
                $('#nav-badge').html(result).removeClass('d-none');
                $('#dropdown-badge').html(result).removeClass('d-none');
            } else {
                $('#nav-badge').html("").addClass('d-none');
                $('#dropdown-badge').html("").addClass('d-none');
            }
        }
    });
}

function openNotification() {
    window.location = '/notification';
}

function setNotificationSeen() {
    ids = $('#ids').val();
    if (ids.length) {
        $.ajaxSetup({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
        });
        $.ajax({
            url: '/notification/seen',
            type: 'POST',
            data: { ids: ids },
            cache: false,
            success: function(result) { cntNotification(); }
        });
    }
}

function showMap(where) {
    var loc = NTT_kabOption[where];
    map.fitBounds([[loc[0],[loc[1]]],[loc[2],loc[3]]]);
}

function showMap2(is_do=false) {
    var selectedLayer = [];
    var urlParam = [];
    var where = $('input[name="region"]:checked').val();
    $('.layermap:checkbox:checked').each(function() {
        checkmap = $(this).attr('value');
        featuremap = $('input[name="opt'+checkmap+'"]:checked').val();
        selectedLayer.push(checkmap + '|' + (typeof featuremap !== 'undefined' ? featuremap : ''));
    });
    if (typeof where !== 'undefined') urlParam.push('r=' + encodeURIComponent(where));
    if (selectedLayer.length) urlParam.push('l=' + selectedLayer.join(','));

    if (typeof where !== 'undefined' && selectedLayer.length)
        $("#btn_proses").prop('disabled', '');
    else $("#btn_proses").prop('disabled', 'disabled');

    target = APP_URL + '/map-iframe/?' + urlParam.join("&") + (is_do ? '&do=yes' : '');
    console.log(target);
    $("#interactive-map").load(target);
}

function showMap3() {
    region = $('#sel_region').val();
    param = $('#hdn_qry').val();
    // target = APP_URL + '/iframe-landaccess/?' + "r=" + region + "&param=" + btoa(param);
    target = APP_URL + '/iframe-landaccess/?';
    // console.log(target);
    $("#interactive-map").load(target);
    // if ($("#map-opt-inner").css("display") != "none") toggleOpt();
    clearMapResult();
}

function showMap4(addr, param = '') {
    target = addr + '/land-access/iframe/' + (param.length ? '?' + param : '');
    $("#interactive-map").load(target);
}

function showMap5(addr, param = '') {
    target = addr + '/land-access/iframe-plus/' + (param.length ? '?' + param : '');
    $("#land-access").load(target);
}

function toggleInteractiveColor(which) {
    $('#color-'+which).fadeToggle();
}

function showInteractiveMap(param = '') {
    target = APP_URL + '/iframe-interactive/?' + (param.length ? param : '');
    $('#interactive-map').load(target);
}

function showInteractiveFeature() {
    feature = [];
    $.each($('input[name="sel_filter"]:checked'), function() {
        map = $(this).val();
        clr = $('#selcolor-'+map).val();
        feature.push(map+','+clr);
    });
    showInteractiveMap('f=' + feature.join('.'));
}

function parseInteractiveMapName(name) {
    name2 = name.substring(0, name.indexOf('_interactive'));
    name2 = name2.split('_');
    name3 = [];
    $.each(name2, function(f, v) {
        v2 = v.charAt(0).toUpperCase() + v.slice(1);
        name3.push(v2);
    });
    return name3.join(' ');
}

function openKuesioner(id) {
    window.open('/kuesioner/' + id, "_blank", "width=900,height=600");
}

function processLayer() {
    input = $('#hdn_geojson').val();
    target = APP_URL + '/iframe-landaccess/?i=' + btoa(input);
    $('#interactive-map').load(target);
}

function genQuery() {
    query = [];
    query2 = [];
    region = $('#sel_region').val();
    if (region != 'all') {
        query.push("daerah = '" + decodeURIComponent(region) + "'");
        query2.push("daerah = '" + decodeURIComponent(region) + "'");
    }
    lstFields.forEach(a => {
        b = a.split("__");
        if (b.length > 1) c = b[1].split("_"); else c = b[0].split("_");
        for (i=0; i < c.length; i++) { c[i] = c[i].charAt(0).toUpperCase() + c[i].slice(1); }
        t = $('#sel_' + a + ' option:selected').text();
        if (t != '') {
            query.push((c.length > 1 ? c.join(' ') : c[0]) + " = '" + t + "'");
            query2.push(a + "='" + t + "'");
        }
    });
    if ($("#qry-res-inner").css("display") == "none") toggleQry();
    $("#txt_qry").html(query.join('<br>AND '));
    $("#hdn_qry").val(query2.join(' AND '));
    $("#btnProcess").removeAttr("disabled");
    clearMapResult();
}

function clearMapResult() {
    $('#txt_result').html('');
}

function getDetailTabular() {
    id = $('#master_tabular_id').val();
    if (id) {
        $.ajax({
            url: '/tabular/listdetail/' + id,
            type: 'GET',
            cache: false,
            success: function (response) {
                list = '<option value="">Pilih Data</option>';
                $.each(response, function(f, v) {
                    list += '<option value="'+v.id+'">'+v.name+'</option>';
                });
                $('#detail_tabular_id').html(list).prop('disabled', '');
            }
        })
    } else {
        $('#detail_tabular_id').html('').prop('disabled', 'disable');
    }
    $('#span_datatype').html('');
}

function getDtlTabDatatype() {
    id = $('#detail_tabular_id').val();
    if (id) {
        $.ajax({
            url: '/tabular/datatype/' + id,
            type: "GET",
            cache: false,
            success: function (response) {
                $('#span_datatype').html(response);
            }
        })
    } else $('#span_datatype').html('');
}

function updateEcoVal() {
    amount = $('#production_amount').val();
    price = $('#unit_price').val();
    if (amount && price) {
        ecoval = amount * price;
        $('#span_ecovalue').html(ecoval.toLocaleString('id-ID'));
        $('#economic_value').val(ecoval);
    }
}

// src: https://blog.abelotech.com/posts/number-currency-formatting-javascript/
function formatNumber(num) {
    return num.toString().replace(/\./g, ',').replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1.')
}

function removeNonNumeric(where) {
	elm = $("#" + where.id);
    elm.val((elm.val()).replace(/[^+0-9.,]/g, ''));
}

function removeItemList() {
    $(".itemlist").remove();
}

function clearInput(id) {
    $("#" + id + "-name").val("");
    $("#" + id).val("");
}

function getItemList(type, target) {
    removeItemList();
    if (type == 'kabkota') idref = $('#provinsi').val();
        else idref = '';
    term = $('#' + target).val();
    if (term.length > 2) {
        $.ajax({
            url: '/' + type + '/getlist/' + term + (idref.length ? '/' + idref : ''),
            type: 'GET',
            cache: true,
            success: function (response) {
                list = '<div id="list-'+type+'" class="itemlist"><ul>';
                i = 0;
                if (response.length) {
                    $.each(response, function (f, v) {
                        list += '<li onClick="setItemList(\''+type+'\', '+v.id+')">'+v.name+'</li>';
                        i++;
                    });
                } else {
                    list += '<li onClick="clearInput(\''+type+'\'); removeItemList();">Tidak ada saran</li>';
                    i = 1;
                }
                list += '</ul></div>';
                elm = $('#' + target);
                posX = elm.offset().left;
                posY = elm.offset().top - 20;
                zIndex = 100;
                $(".content-wrapper").append(list);
                $("#list-" + type).css({'top': posY, 'left': posX, 'height': (i*28 + 2), 'zIndex': zIndex});
            }
        })
    }
}

function setItemList(type, id) {
    removeItemList();
    $.ajax({
        url: '/' + type + '/set/' + id,
        type: 'GET',
        cache: false,
        success: function (response) {
            $('#' + type + '-name').val(response.name);
            $('#' + type).val(response.id);
        }
    })
}

function clearFile(type, where) {
    $('#cur_' + where).val('');
    if (type == 'image') {
        $('#a-' + where).attr('href', APP_URL + '/img/NO_IMAGE.png');
        $('#img-' + where).attr('src', APP_URL + '/img/NO_IMAGE.png');
    } else {
        $('#a-' + where).attr('href', '#');
        $('#a-' + where).html('');
    }
    $('#btn_del' + where).attr('disabled', 'disabled');
}

function addToDashboard(type, where='', id=0) {
    if (type == 'slider') idxSlider++;
    if (type == 'infobox') idxInfobox++;
    if (type == 'chart') idxChart++;
    if (type == 'article') idxArticle++;
    if (idxSlider) $('#tbl_slider').removeClass('d-none');
    if (idxInfobox) $('#tbl_infobox').removeClass('d-none');
    if (idxChart) $('#tbl_chart').removeClass('d-none');
    if (idxArticle) $('#tbl_article').removeClass('d-none');
    if (type == 'slider') {
        $('#tbl_' + type).append('<tr id="tr_slider_' + idxSlider + '"><td class="col-5"><input type="file" id="file_slider_' + idxSlider + '" name="file_slider_' + idxSlider + '" accept="image/png, image/jpeg"></td><td class="col-6"><input type="text" id="title_slider_' + idxSlider + '" name="title_slider_' + idxSlider + '" class="form-control" placeholder="Judul"><input type="text" id="description_slider_' + idxSlider + '" name="description_slider_' + idxSlider + '" class="form-control" placeholder="Deskripsi"><input type="text" id="url_slider_' + idxSlider + '" name="url_slider_' + idxSlider + '" class="form-control" placeholder="URL"></td><td class="col-1"><span class="text-danger" title="Hapus" onclick="$(\'#tr_slider_' + idxSlider + '\').fadeOut(500, function() { $(this).remove() })"><i class="fas fa-trash"></i></span></td></tr>');
    } else {
        $.ajax({
            url: '/' + type + '/getlist',
            type: 'GET',
            cache: true,
            success: function(response) {
                sel = '<input type="hidden" id="hdn_' + type + '_' + (type=='chart' ? idxChart : (type=='article' ? idxArticle : idxInfobox)) + '" name="hdn_' + type + '_' + (type=='chart' ? idxChart : (type=='article' ? idxArticle : idxInfobox)) + '"><select id="sel_' + type + '_' + (type=='chart' ? idxChart : (type=='article' ? idxArticle : idxInfobox)) + '" name="sel_' + type + '_' + (type=='chart' ? idxChart : (type=='article' ? idxArticle : idxInfobox)) + '" class="item-dashboard2 form-control" onchange="$(\'#sel_' + type + '_' + (type=='chart' ? idxChart : (type=='article' ? idxArticle : idxInfobox)) + '\').prop(\'disabled\', \'disabled\');$(\'#hdn_' + type + '_' + (type=='chart' ? idxChart : (type=='article' ? idxArticle : idxInfobox)) + '\').val($(\'#sel_' + type + '_' + (type=='chart' ? idxChart : (type=='article' ? idxArticle : idxInfobox)) + '\').val())"><option value="">--- Pilih ---</option>';
                if (response.length) {
                    $.each(response, function(f, v) {
                        if (type == 'article') {
                            sel += '<option value="' + v.id + '">' + ((v.title).length < 70 ? v.title : (v.title).substring(0, 70) + '...')  + ' [' + v.name + ', ' + v.published_at + ']</option>';
                        } else if (type == 'chart') {
                            sel += '<option value="' + v.id + '">' + ((v.name).length < 100 ? v.name : (v.name).substring(0, 100) + '...') + '</option>';
                        } else {
                            sel += '<option value="' + v.id + '">' + ((v.title).length < 100 ? v.title : (v.title).substring(0, 100) + '...') + '</option>';
                        }
                    });
                } else {
                    sel += '<option value="">--- Tidak ada data ---</option>';
                }
                sel += '</option>';
                $('#tbl_' + type).append('<tr id="tr_' + type + '_' + (type=='chart' ? idxChart : (type=='article' ? idxArticle : idxInfobox)) + '"><td class="col-11">' + sel + '</td><td class="col-1"><span class="text-danger" title="Hapus" onclick="$(\'#tr_' + type + '_' + (type=='chart' ? idxChart : (type=='article' ? idxArticle : idxInfobox)) + '\').fadeOut(500, function() { $(this).remove() })"><i class="fas fa-trash"></i></span></td></tr>');
            }
        });
    }
}

function getDashboardItemName(type, id, where) {
    switch (type) {
        case 'infobox': method = 'title'; break;
        case 'chart': method = 'name'; break;
        case 'article': method = 'title'; break;
    }
    $.ajax({
        url: '/' + type + '/' + method + '/' + id,
        type: 'GET',
        cache: false,
        success: function (response) {
            // console.log(response);
            if (type == 'article') {
                txt = ((response.title).length < 70 ? response.title : (response.title).substring(0, 70) + '...')  + ' [' + response.name + ', ' + response.published_at + ']';
                $('#' + where).val(txt);    
                $('#' + where).attr('title', txt);    
            } else $('#' + where).val(response.name);
        }
    });
}

function genDashboardArticle(id, target) {
    if (id) {
        $.ajax({
            url: '/article/title/' + id,
            type: 'GET',
            cache: false,
            success: function (response) {
                // console.log(response);
                elm = '<div class="item-dashboard"><img class="img-thumbnail img-fluid img-lst-thumbnail mb-2 mx-auto d-block" src="' + APP_URL + '/img/' + ((response.headline_image).length ? 'headline/' + response.headline_image : 'NO_IMAGE.png') + '"/><h6><a class="icraf-green" href="/article/' + response.slug + '" style="font-size: initial">' + response.title + '</a></h6><small>' + response.excerpt + '</small></div>';
                // elm = '<div class="item-dashboard row"><div class="col-2"><img class="img-thumbnail img-fluid img-lst-thumbnail" src="' + APP_URL + '/img/' + ((response.headline_image).length ? 'headline/' + response.headline_image : 'NO_IMAGE.png') + '"/></div><div class="col-10"><h5>' + response.title + '</h5><p>' + response.excerpt + '</p></div></div>';
                // elm = '<div class="card bg-dark text-white"><img class="card-img" src="' + APP_URL + '/img/' + ((response.headline_image).length ? 'headline/' + response.headline_image : 'NO_IMAGE.png') + '"/><div class="card-img-overlay"><h5 class="card-title"><strong>' + response.title + '</strong></h5><p class="card-text">' + response.excerpt + '</p></div></div>';
                $('#' + target).html(elm);
            }
        });
    }
}

function genInfobox(id='', data='', target) {
    if (data == '' && id != '') {
        data_infobox = function() {
            var ret;
            $.ajax({ url: '/infobox/load/' + id, type: 'GET', cache: false, dataType: 'json', async: false, success: function (response) { ret = response; } });
            return ret;
        }();
    } else data_infobox = data;
    if (data_infobox != '') {
        innerhtml = '<div class="inner"><p>'+data_infobox.title+'</p><h3>'+formatNumber(data_infobox.amount)+'</h3></div><div class="icon"><i class="fas fa-'+data_infobox.icon+'"></i></div>';
        switch (data_infobox.color) {
            case 'blue': bg = 'bg-primary'; break;
            case 'green': bg = 'bg-success'; break;
            case 'yellow': bg = 'bg-warning'; break;
            case 'red': bg = 'bg-danger'; break;
        }
        $("#"+target).html(innerhtml).addClass(bg);
    }
}

function genChart(id='', data='', target) {
    if (data == '' && id != '') {
        data_chart = function() {
            var ret;
            $.ajax({ url: '/chart/load/' + id, type: "GET", cache: false, dataType: 'json', async: false, success: function (response) { ret = response; } });
            return ret;
        }();
    } else data_chart = data;
    if (data_chart != '') {
        // console.log(data_chart);
        // var colors = ['#00a65a', '#f3cc12', '#00c0ef', '#f56954', '#d26dde', '#3c8dbc', '#605cff', '#3d9970', '#ff851b', '#3344cc', '#FFCD56', '#4BC0C0', '#36A2EB', '#FF6384', '#FF9F40'];
        var colors = ['#218B82', '#F4C815', '#4382BB', '#F27348', '#EEB8C5', '#8EA4C8', '#DB93A5', '#938F43', '#A9C8C0', '#F9968B', '#26474E', '#9C9359', '#F7CE76', '#81B1CC', '#CA9C95'];
        var chartCanvas = $('#' + target).get(0).getContext('2d');
        var datasets = [];
        for (var i=0; i<data_chart[1].length; i++) {
            var dataset = {};
            dataset['data'] = data_chart[1][i].data;
            if (data_chart[4] == 'pie') {
                dataset['backgroundColor'] = colors;
                dataset['borderColor'] = colors;
            } else {
                dataset['label'] = data_chart[1][i].label;
                dataset['backgroundColor'] = colors[i];
                dataset['borderColor'] = colors[i];
            }
            if (data_chart[4] == 'line') dataset['fill'] = false;
            datasets[i] = dataset;
        }
        var chartData = {
            "labels"  : (data_chart[0].length ? data_chart[0] : [data_chart[2]]),
            "datasets": datasets,
        };
        switch (data_chart[4]) {
            case 'stackbar': case 'bar': chartType = 'bar'; break;
            case 'line': case 'area': chartType = 'line'; break;
            case 'pie': chartType = 'pie'; break;
        }
        switch (data_chart[4]) {
            case 'line': case 'area':
                chartOptions = {
                    responsive: true,
                    maintainAspectRatio: false,
                    legend: { position: 'bottom' },
                    scales: {
                        yAxes: [{
                            ticks: { beginAtZero: true },
                            scaleLabel: {
                                display: true,
                                labelString: 'Jumlah'
                            },
                        }]
                    },
                    title: {
                        text: data_chart[2],
                        display: true,
                    },
                };
                break;
            case 'pie':
                chartOptions = {
                    responsive: true,
                    maintainAspectRatio: false,
                    legend: { position: 'bottom' },
                    animation: { animateScale: true },
                    title: {
                        text: data_chart[2],
                        display: true,
                    },
                };
                break;
            case 'stackbar':
                chartOptions = {
                    responsive: true,
                    maintainAspectRatio: false,
                    legend: { position: 'bottom' },
                    scales: {
                        xAxes: [{ stacked: true }],
                        yAxes: [{
                            stacked: true,
                            ticks: { beginAtZero: true },
                            scaleLabel: {
                                display: true,
                                labelString: 'Jumlah'
                            },
                        }],
                    },
                    title: {
                        text: data_chart[2],
                        display: true,
                    },
                }
                break;
            case 'bar':
                chartOptions = {
                    responsive: true,
                    maintainAspectRatio: false,
                    legend: { position: 'bottom' },
                    scales: {
                        xAxes: [{ stacked: false }],
                        yAxes: [{
                            stacked: false,
                            ticks: { beginAtZero: true },
                            scaleLabel: {
                                display: true,
                                labelString: 'Jumlah'
                            },
                        }],
                    },
                    title: {
                        text: data_chart[2],
                        display: true,
                    },
                };
                break;
        }
        new Chart(chartCanvas, {
            type: chartType,
            data: chartData,
            options: chartOptions,
        });
    }
}