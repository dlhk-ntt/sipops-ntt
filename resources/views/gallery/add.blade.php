@extends('partials.template')

@section('menu_content')
<form action="/gallery/manage/store" method="POST" enctype="multipart/form-data">
    @csrf
    <table class="table table-borderless">
        <tr>
            <td>{{ __('Judul') }} <span class="text-danger">*</span></td>
            <td>
                <input type="text" id="title" name="title" class="form-control @error('title') is-invalid @enderror" autocomplete="off" required value="{{ old('title') }}" onkeyup="generateSlug(this, 'slug')">
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </td>
        </tr>
        <tr>
            <td>Slug/URL <span class="text-danger">*</span></td>
            <td>
                <input type="text" id="slug" name="slug" class="form-control @error('slug') is-invalid @enderror" autocomplete="off" required value="{{ old('slug') }}">
                @error('slug')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </td>
        </tr>
        <tr>
            <td>{{ __('Deskripsi') }} <span class="text-danger">*</span></td>
            <td><textarea id="description" name="description" class="form-control" style="resize: none" required></textarea></td>
        </tr>
        <tr>
            <td>{{ __('Headline Image') }}</td>
            <td><input type="file" id="headline_image" name="headline_image" accept="image/png, image/jpeg"></textarea></td>
        </tr>
        <tr>
            <td>{{ __('Isi Galeri') }} <span class="text-danger">*</span></td>
            <td>
                <textarea id="body" name="body" class="form-control" required></textarea>
                @error('body')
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

@section('customJSLibrary')
<script src="//cdn.ckeditor.com/4.6.2/standard/ckeditor.js"></script>
@stop

@section('customJS')
    CKEDITOR.replace('body', {
        filebrowserUploadUrl: "{{ route('article.upload', ['_token' => csrf_token() ]) }}",
        filebrowserUploadMethod: 'form'
    });
@stop