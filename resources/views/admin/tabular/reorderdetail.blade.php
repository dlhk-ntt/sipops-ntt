@extends('partials.template_admin')

@section('menu_content')
@php $lstDetailTabular = '' @endphp
<h5>{{ $page_title2 }}</h5>
<p>{{ __('Nama Master Tabular') }}: <strong>{{ $data->name }}</strong></p>
<div id="note-sortable">
    <i class="fas fa-check-square"></i> {{ __('Untuk mengubah urutan, klik item pada daftar, kemudian geser ke urutan yang diinginkan') }}
</div>
<form action="/admin/dtabular/{{ $data->id }}/saveorder" method="POST">
    @csrf
    @method('put')
    <ul id="sortable">
        @foreach ($detail as $dt)
            <li id="{{ $dt->id }}" class="ui-state-default">[{{ $dt->order }}] {{ $dt->name }}</li>
            @php $lstDetailTabular .= (strlen($lstDetailTabular) ? "," : "") . $dt->id @endphp
        @endforeach
    </ul>
    <div style="text-align: right">
        <input type="hidden" id="hdn_order" name="hdn_order" value="{{ $lstDetailTabular }}">
        <a class='btn btn-primary' href='#' onClick='history.back()'><i class="fas fa-times"></i> {{ __('Batal') }}</a>
        <button id="btnSave" type='submit' class='btn btn-primary' value='Simpan' disabled><i class="fas fa-save"></i> {{ __('Simpan') }}</button>
    </div>
</form>
@stop

@section('customJS')
$( function() {
    $("#sortable").sortable({
        cursor: "move",
        opacity: 0.7,
        update: function (event, ui) {
            $("#hdn_order").val(($( "#sortable" ).sortable( "toArray" )).join(","));
            $("#btnSave").attr("disabled", false);
        }
    });
})
@stop