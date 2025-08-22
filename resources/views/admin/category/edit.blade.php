@extends('partials.template_admin')

@section('menu_content')
<h5>{{ $page_title2 }}</h5>
<form action="/admin/category/{{ $data->id }}" method="POST">
    @csrf
    @method('put')
    <table class="table table-borderless">
        <tr>
            <td>{{ __('Nama Kategori') }} <span class="text-danger">*</span></td>
            <td>
                <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" autocomplete="off" required value="{{ old('name', $data->name) }}" onkeyup="generateSlug(this, 'slug')">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </td>
        </tr>
        <tr>
            <td>Slug/URL <span class="text-danger">*</span></td>
            <td>
                <input type="text" id="slug" name="slug" class="form-control @error('slug') is-invalid @enderror" autocomplete="off" required value="{{ old('slug', $data->slug) }}">
                @error('slug')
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