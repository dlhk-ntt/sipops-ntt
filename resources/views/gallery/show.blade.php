@extends('partials.template')

@section('menu_content')
<small>{{ __('Ditulis oleh') }} <strong>{{ $gallery->user->name }}</strong> {{ __('pada') }} <strong>{{ $gallery->published_at }}</strong></small>
<hr>
<img class="img-thumbnail img-fluid d-block mx-auto" style="max-height: 300px" src="{{ $gallery->headline_image ? asset('img/headline_gallery') . "/" . $gallery->headline_image : asset('img') . "/NO_IMAGE.png" }}"/>
<br>
<p>{{ $gallery->description }}</p>
<br>
{!! $gallery->body !!}
@stop