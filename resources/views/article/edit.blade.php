@extends('partials.template')

@section('menu_content')
<form action="/article/manage/{{ $data->id }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('put')
    <table class="table table-borderless">
        <tr>
            <td>{{ __('Judul') }} <span class="text-danger">*</span></td>
            <td>
                <input type="text" id="title" name="title" class="form-control @error('title') is-invalid @enderror" autocomplete="off" required value="{{ old('title', $data->title) }}" onkeyup="generateSlug(this, 'slug')">
                @error('title')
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
            <td>{{ __('Kategori') }}</td>
            <td>
                <select id="category_id" name="category_id" class="form-control" required>
                    <option value="">{{ __('Pilih kategori') }}</option>
                    @foreach ($categories as $c)
                        <option value="{{ $c->id }}" @if ($data->category_id == $c->id) selected @endif>{{ $c->name }}</option>
                    @endforeach
                </select>
                @error('category')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </td>
        </tr>
        <tr>
            <td>{{ __('Kutipan') }} <span class="text-danger">*</span></td>
            <td><textarea id="excerpt" name="excerpt" class="form-control" style="resize: none" required>{{ $data->excerpt }}</textarea></td>
        </tr>
        <tr>
            <td>{{ __('Headline Image') }}</td>
            <td>
                <a id="a-headline_image" href="{{ $data->headline_image ? asset('img/headline') . "/" . $data->headline_image : asset('img') . "/NO_IMAGE.png" }}" target="_blank"><img id="img-headline_image" class="img-fluid img-dtl-commodity d-block mb-1" src="{{ $data->headline_image ? asset('img/headline') . "/" . $data->headline_image : asset('img') . "/NO_IMAGE.png" }}"></a>
                <input type="hidden" id="hdn_headline_image" name="hdn_headline_image" value="{{ $data->headline_image }}">
                <input type="hidden" id="cur_headline_image" name="cur_headline_image" value="{{ $data->headline_image }}">
                <button type="button" id="btn_delphoto" class="btn btn-danger btn-sm" onclick="clearFile('image', 'headline_image')" title="{{ __('Hapus gambar') }}" @if (!$data->headline_image) disabled @endif><i class="fas fa-trash"></i></button> <input type="file" id="headline_image" name="headline_image" accept="image/png, image/jpeg">
            </td>
        </tr>
        <tr>
            <td>{{ __('Isi Artikel') }} <span class="text-danger">*</span></td>
            <td>
                <textarea id="body" name="body" class="form-control" required>{{ $data->body }}</textarea>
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