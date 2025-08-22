@extends('partials.template_admin')

@section('menu_content')
<h5>{{ $page_title2 }}</h5>
<form action="/admin/chart/store" method="POST">
    @csrf
    <table class="table table-borderless">
        <tr>
            <td>{{ __('Nama Master Grafik') }} <span class="text-danger">*</span></td>
            <td>
                <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" autocomplete="off" required value="{{ old('name') }}">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </td>
        </tr>
        <tr>
            <td>{{ __('Deskripsi') }}</td>
            <td>
                <input type="text" id="description" name="description" class="form-control @error('description') is-invalid @enderror" autocomplete="off" value="{{ old('description') }}">
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </td>
        </tr>
        <tr>
            <td>{{ __('Tipe Grafik') }} <span class="text-red">*</span></td>
            <td>
                <table class="table table-borderless">
                    <tr>
                        <td><input type="radio" id="chart_type" name="chart_type" value="pie" required> Pie Chart</td>
                        <td><input type="radio" id="chart_type" name="chart_type" value="line" required> Line Chart</td>
                        <td><input type="radio" id="chart_type" name="chart_type" value="area" required> Area Chart</td>
                    </tr>
                    <tr>
                        <td><input type="radio" id="chart_type" name="chart_type" value="bar" required> Bar Chart</td>
                        <td><input type="radio" id="chart_type" name="chart_type" value="stackbar" required> Stacked Bar Chart</td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td>{{ __('Sumber Data (Tabular)') }} <span class="text-red">*</span></td>
            <td>
                <select id="master_tabular_id" name="master_tabular_id" class="form-control" required>
                    <option value="">{{ __('Pilih Sumber Data') }}</option>
                    @foreach ($tabular as $t)
                        <option value="{{ $t->id }}">{{ $t->name }}</option>
                    @endforeach
                </select>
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