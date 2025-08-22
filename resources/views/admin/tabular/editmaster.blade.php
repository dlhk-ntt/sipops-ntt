@extends('partials.template_admin')

@section('menu_content')
<h5>{{ $page_title2 }}</h5>
<form action="/admin/tabular/{{ $data->id }}" method="POST">
    @csrf
    @method('put')
    <table class="table table-borderless">
        <tr>
            <td>{{ __('Nama Master Tabular') }} <span class="text-danger">*</span></td>
            <td>
                <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" autocomplete="off" required value="{{ old('name', $data->name) }}">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </td>
        </tr>
        <tr>
            <td>{{ __('Deskripsi') }} <span class="text-danger">*</span></td>
            <td>
                <input type="text" id="description" name="description" class="form-control @error('description') is-invalid @enderror" autocomplete="off" required value="{{ old('description', $data->description) }}">
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </td>
        </tr>
        <tr>
            <td>{{ __('Nama Tabel') }} <span class="text-danger">*</span></td>
            <td>
                <input type="text" id="table_name" name="table_name" class="form-control @error('table_name') is-invalid @enderror" autocomplete="off" required value="{{ old('table_name', $data->table_name) }}">
                @error('table_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </td>
        </tr>
        <tr>
            <td>{{ __('Status') }}</td>
            <td>
                <input type="checkbox" id="status" name="status" @if($data->status == "active") checked @endif> {{ __('Aktif') }}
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