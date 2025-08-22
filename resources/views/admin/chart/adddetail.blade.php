@extends('partials.template_admin')

@section('menu_content')
<h5>{{ $page_title2 }}</h5>
<p>{{ __('Nama Master Grafik') }}: <strong>{{ $master->name }}</strong></p>
<p>{{ __('Sumber Data (Tabular)') }}: <strong>{{ $master->mastertabular->name }}</strong></p>
<form action="/admin/dchart/{{ $master->id }}/store" method="POST">
    @csrf
    <table class="table table-borderless">
        <tr>
            <td>{{ __('Nama Kolom Tabular') }}</td>
            <td>
                <select id="detail_tabular_id" name="detail_tabular_id" class="form-control" onchange="getDtlTabDatatype()" required>
                    <option value="">{{ __('Pilih kolom') }}</option>
                    @foreach ($column as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </td>
        </tr>
        <tr>
            <td>{{ __('Tipe Data') }}</td>
            <td><span id="span_datatype"></span></td>
        </tr>
        <tr>
            <td>{{ __('Sumbu') }}</td>
            <td>
                <input type="radio" id="axis" name="axis" value="X" required> X &nbsp;&nbsp;&nbsp;&nbsp; <input type="radio" id="axis" name="axis" value="Y" required> Y
            </td>
        </tr>
        <tr>
            <td>{{ __('Tampilkan Jumlah Nilai') }}</td>
            <td>
                <input type="checkbox" id="sum_value" name="sum_value"> {{ __('Ya') }}
            </td>
        </tr>
        <tr>
            <td colspan="2" style="text-align: right">
                <a class='btn btn-primary' href='#' onClick='history.back()'><i class="fas fa-times"></i> {{ __('Batal') }}</a>
                <button type='submit' class='btn btn-primary' value='Simpan'><i class="fas fa-save"></i> {{ __('Simpan') }}</button>
            </td>
        </tr>
    </table>
</form>
@stop