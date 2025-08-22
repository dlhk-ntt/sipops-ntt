@extends('partials.template_admin')

@section('menu_content')
<h5>{{ $page_title2 }}</h5>
<p>{{ __('Nama Master Tabular') }}: <strong>{{ $data->name }}</strong></p>
<form action="/admin/tabular/{{ $data->id }}/domigrate" method="POST" enctype="multipart/form-data">
    @csrf
    <table class="table table-borderless">
        <tr>
            <td>{{ __('Template data tabular') }}</td>
            <td><button type="button" class="btn btn-primary btn-sm" onclick="downloadTabularTemplate({{ $data->id }})"><i class="fas fa-download"></i> {{ __('Unduh') }}</button></td>
        </tr>
        <tr>
            <td>{{ __('Pilih file') }}</td>
            <td><input type="file" id="migration_file" name="migration_file" accept="application/vnd.ms-excel, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet"></td>
        </tr>
        <tr>
            <td></td>
            <td><input type="checkbox" id="chk_clear" name="chk_clear">&nbsp;&nbsp;{{ trans('Hapus semua data yang ada') }}</td>
        </tr>
        <tr>
            <td colspan="2" style="text-align: right">
                <a class='btn btn-primary' href='#' onClick='history.back()'><i class="fas fa-times"></i> {{ __('Batal') }}</a>
                <button type='submit' class='btn btn-primary' value='Process'><i class="fas fa-arrow-right"></i> {{ __('Proses') }}</button>
            </td>
        </tr>
    </table>
</form>
@stop