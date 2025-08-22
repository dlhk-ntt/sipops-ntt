@extends('partials.template')

@section('menu_content')
@if (count($data))
@php $i=0 @endphp
@foreach ($data as $d)
    @if ($i%4 == 0) <div class="row"> @endif
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <div class="commodity-item">
                    <div>
                        <img class="img-fluid img-thumbnail img-lst-thumbnail mx-auto d-block mb-1" src="{{ $d->headline_image ? asset('img/headline_gallery') . "/" . $d->headline_image : asset('img') . "/NO_IMAGE.png" }}">
                    </div>
                    <h5><a class="text-primary" href="/gallery/{{ $d->slug }}">{{ $d->title }}</a></h5>
                    <p>{{ $d->description }}</p>
                    <small>{{ __('Ditulis oleh') }} <strong>{{ $d->user->name }}</strong> {{ __('pada') }} <strong>{{ $d->published_at }}</strong></small>
                </div>
            </div>
        </div>
    </div>
    @if ($i%4 == 3 || $loop->last) </div> @endif
    @php $i++ @endphp
@endforeach
<div class="p-1 d-flex justify-content-end">
    {{ $data->links() }}
</div>
@else
<div class="article-list row justify-content-center">--- {{ __('Tidak ada data') }} ---</div>
@endif
@stop