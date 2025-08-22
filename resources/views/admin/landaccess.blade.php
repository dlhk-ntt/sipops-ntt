@extends('partials.template_admin')

@section('menu_content')
@php
    $landAccess = json_decode($data->landaccess_app);
@endphp
<h5>{{ $page_title2 }}</h5>
<form action="/admin/landaccess" method="POST">
    @csrf
    @method('put')
    <table class="table table-borderless">
        <tr>
            <td>{{ __('Alamat/URL Aplikasi') }}</td>
            <td><input type="text" id="la_addr" name="la_addr" class="form-control" autocomplete="off" value="{{ $landAccess->addr }}"></td>
        </tr>
        <tr>
            <td>{{ __('Perbesaran') }}</td>
            <td><input type="number" id="la_zoom" name="la_zoom" class="form-control" autocomplete="off" value="{{ $landAccess->zoom }}"></td>
        </tr>
        <tr>
            <td>{{ __('Posisi tengah peta') }}</td>
            <td>
                <table class="table table-borderless">
                    <tr>
                        <td>{{ __('Lintang') }}</td><td><input type="number" id="la_lat" name="la_lat" class="form-control" autocomplete="off" value="{{ $landAccess->lat }}"></td>
                    </tr>
                    <tr>
                        <td>{{ __('Bujur') }}</td><td><input type="number" id="la_long" name="la_long" class="form-control" autocomplete="off" value="{{ $landAccess->long }}"></td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td colspan="2" style="text-align: right">
                <button type='submit' class='btn btn-primary' value='Simpan'><i class="fas fa-save"></i> {{ __('Simpan') }}</button>
            </td>
        </tr>
    </table>
</form>
@stop