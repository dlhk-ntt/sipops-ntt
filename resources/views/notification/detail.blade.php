@extends('partials.template')

@section('menu_content')
<table class="table table-borderless">
    <tr>
        <td>{{ __('Dari') }}</td>
        <td>{{ $data->notiffrom->name }}</td>
    </tr>
    <tr>
        <td>{{ __('Ke') }}</td>
        <td>{{ $data->notifto->name }}</td>
    </tr>
    <tr>
        <td>{{ __('Kelompok Data') }}</td>
        <td>{{ ucfirst($data->data_group) }}</td>
    </tr>
    <tr>
        <td>{{ __('Jenis') }}</td>
        <td>{{ $data->type }}</td>
    </tr>
    <tr>
        <td>{{ __('Hasil') }}</td>
        <td>{{ $data->result }}</td>
    </tr>
    <tr>
        <td colspan="2" style="text-align: right">
            <a class='btn btn-primary' href='#' onClick='history.back()'><i class="fas fa-arrow-left"></i> {{ __('Kembali') }}</a>
        </td>
    </tr>
</table>
@stop