@extends('partials.template_admin')

@section('menu_content')
<h5>{{ $page_title2 }}</h5>
<form action="/admin/infobox/{{ $data->id }}" method="POST">
    @csrf
    @method('put')
    <table class="table table-borderless">
        <tr>
            <td>{{ __('Judul') }} <span class="text-danger">*</span></td>
            <td>
                <input type="text" id="title" name="title" class="form-control @error('title') is-invalid @enderror" autocomplete="off" required value="{{ old('title', $data->title) }}">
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
                    <option value="blue" @if ($data->color == 'blue') selected @endif>{{ __('Biru') }}</option>
                    <option value="green" @if ($data->color == 'green') selected @endif>{{ __('Hijau') }}</option>
                    <option value="yellow" @if ($data->color == 'yellow') selected @endif>{{ __('Kuning') }}</option>
                    <option value="red" @if ($data->color == 'red') selected @endif>{{ __('Merah') }}</option>
                </select>
            </td>
        </tr>
        <tr>
            <td>{{ __('Ikon') }}</td>
            <td>
                <input type="radio" id="icon" name="icon" value="user" @if ($data->icon == 'user') checked @endif> <i class="fas fa-user"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                <input type="radio" id="icon" name="icon" value="table" @if ($data->icon == 'table') checked @endif> <i class="fas fa-table"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                <input type="radio" id="icon" name="icon" value="tree" @if ($data->icon == 'tree') checked @endif> <i class="fas fa-tree"></i>&nbsp;&nbsp;&nbsp;&nbsp;
                <input type="radio" id="icon" name="icon" value="chart-pie" @if ($data->icon == 'chart-pie') checked @endif> <i class="fas fa-chart-pie"></i>&nbsp;&nbsp;&nbsp;&nbsp;
            </td>
        </tr>
        <tr>
            <td>{{ __('Sumber Data (Tabular)') }} <span class="text-danger">*</span></td>
            <td>
                <select id="master_tabular_id" name="master_tabular_id" class="form-control" required onchange="getDetailTabular()">
                    <option value="">{{ __('Pilih Sumber Data') }}</option>
                    @foreach ($tabular as $t)
                        <option value="{{ $t->id }}" @if ($data->master_tabular_id == $t->id) selected @endif>{{ $t->name }} [{{ $t->description }}]</option>
                    @endforeach
                </select>
            </td>
        </tr>
        <tr>
            <td>{{ __('Nama Kolom Tabular') }} <span class="text-danger">*</span></td>
            <td>
                <select id="detail_tabular_id" name="detail_tabular_id" class="form-control" onchange="getDtlTabDatatype()" required>
                    <option value=""> Pilih Data </option>
                    @foreach ($detaillist as $d)
                        <option value="{{ $d->id }}" @if ($data->detail_tabular_id == $d->id) selected @endif> {{ $d->name }}</option>
                    @endforeach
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
                <input type="checkbox" id="sum_value" name="sum_value" @if ($data->sum_value) checked @endif> {{ __('Ya') }}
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

@section('customJS')
getDtlTabDatatype()
@stop