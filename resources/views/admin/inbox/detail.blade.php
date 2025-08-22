@extends('partials.template_admin')

@section('menu_content')
@php
switch ($data->type) {
    case 'inforeq': $type = '<i class="fas fa-question-circle text-primary" title="'. __('Permintaan Informasi') .'">'; break;
    case 'offer': $type = '<i class="fas fa-file text-success" title="'. __('Penawaran') .'">'; break;
    case 'complaint': $type = '<i class="fas fa-exclamation-triangle text-danger" title="'. __('Keluhan') .'">'; break;
}
@endphp
<h5>{{ $page_title2 }}</h5>
<table class="table table-borderless">
    <tr>
        <td class="col-3">{{ __('Nama') }}</td>
        <td>{{ $data->name }}</td>
    </tr>
    <tr>
        <td>{{ __('Nama Perusahaan') }}</td>
        <td>{{ $data->company_name }}</td>
    </tr>
    <tr>
        <td>{{ __('Email') }}</td>
        <td>{{ $data->email }}</td>
    </tr>
    <tr>
        <td>{{ __('No. Telepon') }}</td>
        <td>{{ $data->contact_no }}</td>
    </tr>
    <tr>
        <td>{{ __('Jenis') }}</td>
        <td>{!! $type !!}</td>
    </tr>
    <tr>
        <td>{{ __('Judul Pesan') }}</td>
        <td>{{ $data->title }}</td>
    </tr>
    <tr>
        <td>{{ __('Isi Pesan') }}</td>
        <td>{{ $data->body }}</td>
    </tr>
    <tr>
        <td colspan="2" style="text-align: right">
            <a href="/admin/inbox" class="btn btn-primary"><i class="fas fa-arrow-left"></i> {{ __('Kembali') }}</a>
        </td>
    </tr>
</table>
@stop