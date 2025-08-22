@extends('partials.template_admin')

@section('menu_content')
<h5>{{ $page_title2 }}</h5>
<form action="/admin/regulation/{{ $data->id }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('put')
    <table class="table table-borderless">
        <tr>
            <td>{{ __('Nama Regulasi') }} <span class="text-danger">*</span></td>
            <td>
                <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" autocomplete="off" required value="{{ old('name', $data->name) }}">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </td>
        </tr>
        <tr>
            <td>{{ __('Deskripsi') }}</td>
            <td>
                <input type="text" id="description" name="description" class="form-control @error('description') is-invalid @enderror" autocomplete="off" value="{{ old('description', $data->description) }}">
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </td>
        </tr>
        <tr>
            <td>{{ __('Upload File Regulasi') }}</td>
            <td>
                @if ($data->file) <a href="/regulation/{{ $data->id }}" target="_blank" title="{{ __('Tampilkan') }}">{{ $data->file }}</a><br>@endif
                <input type="hidden" id="old_file" name="old_file" value="{{ $data->file }}">
                <input type="file" id="file" name="file" @error('file') class="is-invalid" @enderror value="{{ old('file') }}">
                @error('file')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </td>
        </tr>
        <tr><td colspan="2" style="text-align: center">--- {{ __('Atau') }} ---</td></tr>
        <tr>
            <td>{{ __('Alamat/URL File Regulasi') }}</td>
            <td>
                <input type="text" id="url" name="url" class="form-control @error('url') is-invalid @enderror" value="{{ old('url', $data->url) }}">
                @error('url')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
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