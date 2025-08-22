@extends('partials.template_admin')

@section('menu_content')
<h5>{{ $page_title2 }}</h5>
<form action="/admin/infobox/store" method="POST">
    @csrf
    <table class="table table-borderless">
        <tr>
            <td>{{ __('Judul') }} <span class="text-danger">*</span></td>
            <td>
                <input type="text" id="title" name="title" class="form-control @error('title') is-invalid @enderror" autocomplete="off" required value="{{ old('title') }}">
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </td>
        </tr>
        <tr>
            <td>{{ __('Warna') }} <span class="text-danger">*</span></td>
            <td>
                <select id="color" name="color" class="form-control" required>
                    <option value="">{{ __('Pilih data') }}</option>
                    <option value="blue">{{ __('Biru') }}</option>
                    <option value="green">{{ __('Hijau') }}</option>
                    <option value="yellow">{{ __('Kuning') }}</option>
                    <option value="red">{{ __('Merah') }}</option>
                </select>
            </td>
        </tr>
        <tr>
            <td>{{ __('Ikon') }}</td>
            <td>
                <input type="radio" id="icon" name="icon" value="user"> <i class="fas fa-user"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                <input type="radio" id="icon" name="icon" value="table"> <i class="fas fa-table"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                <input type="radio" id="icon" name="icon" value="tree"> <i class="fas fa-tree"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                <input type="radio" id="icon" name="icon" value="chart-pie"> <i class="fas fa-chart-pie"></i>&nbsp;&nbsp;&nbsp;&nbsp;
            </td>
        </tr>
        <tr>
            <td>{{ __('Sumber Data (Tabular)') }} <span class="text-danger">*</span></td>
            <td>
                <select id="master_tabular_id" name="master_tabular_id" class="form-control" required onchange="getDetailTabular()">
                    <option value="">{{ __('Pilih Sumber Data') }}</option>
                    @foreach ($tabular as $t)
                        <option value="{{ $t->id }}">{{ $t->name }} [{{ $t->description }}]</option>
                    @endforeach
                </select>
            </td>
        </tr>
        <tr>
            <td>{{ __('Nama Kolom Tabular') }} <span class="text-danger">*</span></td>
            <td>
                <select id="detail_tabular_id" name="detail_tabular_id" class="form-control" onchange="getDtlTabDatatype()" required disabled>
                </select>
            </td>
        </tr>
        <tr>
            <td>{{ __('Tipe Data') }}</td>
            <td><span id="span_datatype"></span></td>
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