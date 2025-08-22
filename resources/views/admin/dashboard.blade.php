@extends('partials.template_admin')

@section('menu_content')
<h5>{{ $page_title2 }}</h5>
@php
    $idxSlider = 0;
    $lstSlider = json_decode($data->carousel);
    $genSlider = '';
    $idxInfobox = 0;
    $lstInfobox = json_decode($data->infobox);
    $genInfobox = '';
    $idxChart = 0;
    $lstChart = json_decode($data->chart);
    $genChart = '';
    $idxArticle = 0;
    $lstArticle = json_decode($data->article);
    $genArticle = '';
@endphp
{{-- @dd($lstChart) --}}
<form action="/admin/dashboard" method="POST" enctype="multipart/form-data" onsubmit="return setCounter()">
    @csrf
    @method('put')
    <table class="table table-borderless">
        <tr>
            <td class="col-2">{{ __('Tata Letak') }}</td>
            <td class="col-10"><img src="{{ asset('img') }}/Layout_dashboard_infobox.png" style="max-height: 400px"></td>
        </tr>
        <tr>
            <td>Slider</td>
            <td>
                <span class="btn btn-primary btn-sm" onclick="addToDashboard('slider', 'get')"><i class="fas fa-plus"></i> {{ __('Tambah') }}</span>
                <table id="tbl_slider" class="table table-borderless">
                    @foreach ($lstSlider as $s)
                        @php
                            $idxSlider++;
                        @endphp
                        <tr id="tr_slider_{{ $idxSlider }}">
                            <td class="col-6">
                                <a id="a-file_slider_{{ $idxSlider }}" href="{{ $s->file ? asset('img/carousel') . "/" . $s->file : asset('img') . "/NO_IMAGE.png" }}" target="_blank"><img id="img-file_slider_{{ $idxSlider }}" class="img-fluid img-lst-thumbnail mx-auto d-block my-1" src="{{ $s->file ? asset('img/carousel') . "/" . $s->file : asset('img') . "/NO_IMAGE.png" }}"></a>
                                <input type="hidden" id="hdn_file_slider_{{ $idxSlider }}" name="hdn_file_slider_{{ $idxSlider }}" value="{{ $s->file }}">
                                <input type="hidden" id="cur_file_slider_{{ $idxSlider }}" name="cur_file_slider_{{ $idxSlider }}" value="{{ $s->file }}">
                                <button type="button" id="btn_delfile_slider_{{ $idxSlider }}" class="btn btn-danger btn-sm" onclick="clearFile('image', 'file_slider_{{ $idxSlider }}')" title="{{ __('Hapus gambar') }}" @if (!$s->file) disabled @endif><i class="fas fa-trash"></i></button>
                                <input type="file" id="file_slider_{{ $idxSlider }}" name="file_slider_{{ $idxSlider }}" accept="image/png, image/jpeg">
                            </td>
                            <td class="col-5">
                                <input type="text" id="title_slider_{{ $idxSlider }}" name="title_slider_{{ $idxSlider }}" class="form-control" placeholder="Judul" value="{{ $s->title }}"><input type="text" id="description_slider_{{ $idxSlider }}" name="description_slider_{{ $idxSlider }}" class="form-control" placeholder="Deskripsi" value="{{ $s->description }}"><input type="text" id="url_slider_{{ $idxSlider }}" name="url_slider_{{ $idxSlider }}" class="form-control" placeholder="URL" value="{{ $s->url }}">
                            </td>
                            <td class="col-1">
                                <span class="text-danger" title="Hapus" onclick="$('#tr_slider_{{ $idxSlider }}').fadeOut(500, function() { $(this).remove() })"><i class="fas fa-trash"></i></span>
                            </td>
                        </tr>
                    @endforeach
                </table>
            </td>
        </tr>
        <tr>
            <td>{{ __('Kotak Info') }}</td>
            <td>
                <span class="btn btn-primary btn-sm" onclick="addToDashboard('infobox', 'get')"><i class="fas fa-plus"></i> {{ __('Tambah') }}</span>
                <table id="tbl_infobox" class="table table-borderless">
                    @foreach ($lstInfobox as $i)
                        @php
                            $idxInfobox++;
                            $genInfobox .= 'getDashboardItemName("infobox", ' . $i . ', "inp_infobox_' . $idxInfobox . '");';
                        @endphp
                        <tr id="tr_infobox_{{ $idxInfobox }}">
                            <td class="col-11">
                                <input type="hidden" id="hdn_infobox_{{ $idxInfobox }}" name="hdn_infobox_{{ $idxInfobox }}" value="{{ $i }}">
                                <input type="text" id="inp_infobox_{{ $idxInfobox }}" name="inp_infobox_{{ $idxInfobox }}" class="item-dashboard2 form-control" value="" disabled>
                            </td>
                            <td class="col-1">
                                <span class="text-danger" title="Hapus" onclick="$('#tr_infobox_{{ $idxInfobox }}').fadeOut(500, function() { $(this).remove() })"><i class="fas fa-trash"></i></span>
                            </td>
                        </tr>
                     @endforeach
                </table>
            </td>
        </tr>
        <tr>
            <td>{{ __('Grafik') }}</td>
            <td>
                <span class="btn btn-primary btn-sm" onclick="addToDashboard('chart', 'get')"><i class="fas fa-plus"></i> {{ __('Tambah') }}</span>
                <table id="tbl_chart" class="table table-borderless">
                    @foreach ($lstChart as $c)
                        @php
                            $idxChart++;
                            $genChart .= 'getDashboardItemName("chart", ' . $c . ', "inp_chart_' . $idxChart . '");';
                        @endphp
                        <tr id="tr_chart_{{ $idxChart }}">
                            <td class="col-11">
                                <input type="hidden" id="hdn_chart_{{ $idxChart }}" name="hdn_chart_{{ $idxChart }}" value="{{ $c }}">
                                <input type="text" id="inp_chart_{{ $idxChart }}" name="inp_chart_{{ $idxChart }}" class="item-dashboard2 form-control" value="" disabled>
                            </td>
                            <td class="col-1">
                                <span class="text-danger" title="Hapus" onclick="$('#tr_chart_{{ $idxChart }}').fadeOut(500, function() { $(this).remove() })"><i class="fas fa-trash"></i></span>
                            </td>
                        </tr>
                    @endforeach
                </table>
            </td>
        </tr>
        <tr>
            <td>{{ __('Artikel') }}</td>
            <td>
                <span class="btn btn-primary btn-sm" onclick="addToDashboard('article', 'get')"><i class="fas fa-plus"></i> {{ __('Tambah') }}</span>
                <table id="tbl_article" class="table table-borderless">
                    @foreach ($lstArticle as $a)
                        @php
                            $idxArticle++;
                            $genArticle .= 'getDashboardItemName("article", ' . $a . ', "inp_article_' . $idxArticle . '");';
                        @endphp
                        <tr id="tr_article_{{ $idxArticle }}">
                            <td class="col-11">
                                <input type="hidden" id="hdn_article_{{ $idxArticle }}" name="hdn_article_{{ $idxArticle }}" value="{{ $a }}">
                                <input type="text" id="inp_article_{{ $idxArticle }}" name="inp_article_{{ $idxArticle }}" class="item-dashboard2 form-control" value="" disabled>
                            </td>
                            <td class="col-1">
                                <span class="text-danger" title="Hapus" onclick="$('#tr_article_{{ $idxArticle }}').fadeOut(500, function() { $(this).remove() })"><i class="fas fa-trash"></i></span>
                            </td>
                        </tr>
                    @endforeach
                </table>
            </td>
        </tr>
        <tr>
            <td colspan="2" style="text-align: right">
                <button type='submit' class='btn btn-primary' value='Simpan'><i class="fas fa-save"></i> {{ __('Simpan') }}</button>
                <input type="hidden" id="cnt_slider" name="cnt_slider">
                <input type="hidden" id="cnt_infobox" name="cnt_infobox">
                <input type="hidden" id="cnt_chart" name="cnt_chart">
                <input type="hidden" id="cnt_article" name="cnt_article">
            </td>
        </tr>
    </table>
</form>
@stop

@section('customJS')
idxSlider = {{ $idxSlider }};
idxInfobox = {{ $idxInfobox }};
idxChart = {{ $idxChart }};
idxArticle = {{ $idxArticle }};
eval('{!! $genSlider !!}');
eval('{!! $genInfobox !!}');
eval('{!! $genChart !!}');
eval('{!! $genArticle !!}');
if (!idxSlider) $('#tbl_slider').addClass('d-none');
if (!idxInfobox) $('#tbl_infobox').addClass('d-none');
if (!idxChart) $('#tbl_chart').addClass('d-none');
if (!idxArticle) $('#tbl_article').addClass('d-none');

function setCounter() {
    $("#cnt_slider").val(idxSlider);
    $("#cnt_infobox").val(idxInfobox);
    $("#cnt_chart").val(idxChart);
    $("#cnt_article").val(idxArticle);
}
@stop