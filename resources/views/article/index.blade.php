@extends('partials.template')

@section('menu_top_content')
{{ __('Kategori') }}:
<select id="sel_category" name="sel_category" class="form-control d-inline" style="width: 200px" onchange="showCategory()">
    <option value="-">{{ __('Pilih kategori') }}</option>
    @foreach ($categories as $c)
    <option value="{{ $c->slug }}">{{ $c->name }}</option>        
    @endforeach
</select>
@stop

@section('menu_content')
@if (count($data))
@foreach ($data as $d)
    @if ($loop->iteration > 1) <hr> @endif
    <div class="article-list row">
        <div class="headline-img col-2">
            <img class="img-thumbnail img-fluid img-lst-thumbnail" src="{{ $d->headline_image ? asset('img/headline') . "/" . $d->headline_image : asset('img') . "/NO_IMAGE.png" }}"/>
        </div>
        <div class="article-detail col-10">
            <h4><a href="/article/{{ $d->slug }}">{{ $d->title }}</a></h4>
            <small>{{ __('Ditulis oleh') }} <a href="/article/author/{{ $d->user->name }}">{{ $d->user->name }}</a> {{ __('pada') }} <strong>{{ $d->published_at }}</strong>, {{ __('di bawah kategori') }} <a href="/article/category/{{ $d->category->slug }}">{{ $d->category->name }}</a></small>
            <p>{{ $d->excerpt }}</p>
        </div>
    </div>
@endforeach
<div class="p-1 d-flex justify-content-end">
    {{ $data->links() }}
</div>
@else
<div class="article-list row justify-content-center">--- {{ __('Tidak ada artikel') }} ---</div>
@endif
@stop