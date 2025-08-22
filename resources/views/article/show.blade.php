@extends('partials.template')

@section('menu_content')
{{-- @dd($article) --}}
{{-- <h3>{{ $article->title }}</h3> --}}
<small>{{ __('Ditulis oleh') }} <strong>{{ $article->user->name }}</strong> pada <strong>{{ $article->published_at }}</strong>, {{ __('di bawah kategori') }} <a href="/category/{{ $article->category->slug }}">{{ $article->category->name }}</a></small>
<hr>
<img class="img-thumbnail img-fluid d-block mx-auto" style="max-height: 300px" src="{{ $article->headline_image ? asset('img/headline') . "/" . $article->headline_image : asset('img') . "/NO_IMAGE.png" }}"/>
<br>
{!! $article->body !!}
@stop