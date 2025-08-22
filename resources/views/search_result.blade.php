@extends('partials.template')

@section('menu_content')
<h5>{{ __('Kata kunci') }}: <strong>{{ $query }}</strong></h5>
{{-- Article --}}
<div class="card card-primary">
    <div class="card-header">{{ __('Artikel') }}: <strong>{{ count($article) }}</strong></div>
    @if (count($article))
        <div class="card-body">
            @php $i=0 @endphp
            @foreach ($article as $d)
                @if ($i%4 == 0) <div class="row"> @endif
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="commodity-item">
                                <div>
                                    <img class="img-fluid img-thumbnail img-lst-thumbnail mx-auto d-block mb-1" src="{{ $d->headline_image ? asset('img/headline') . "/" . $d->headline_image : asset('img') . "/NO_IMAGE.png" }}">
                                </div>
                                <h5><a class="text-primary" href="/article/{{ $d->slug }}">{{ $d->title }}</a></h5>
                                <p>{{ $d->excerpt }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                @if ($i%4 == 3 || $loop->last) </div> @endif
                @php $i++ @endphp
            @endforeach
        </div>
    @endif
</div>
{{-- Gallery --}}
<div class="card card-primary">
    <div class="card-header">{{ __('Galeri') }}: <strong>{{ count($gallery) }}</strong></div>
    @if (count($gallery))
        <div class="card-body">
            @php $i=0 @endphp
            @foreach ($gallery as $d)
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
                            </div>
                        </div>
                    </div>
                </div>
                @if ($i%4 == 3 || $loop->last) </div> @endif
                @php $i++ @endphp
            @endforeach
        </div>
    @endif
</div>
{{-- Commodity --}}
<div class="card card-primary">
    <div class="card-header">{{ __('Komoditas') }}: <strong>{{ count($commodity) }}</strong></div>
    @if (count($commodity))
        <div class="card-body">
            @php $i=0 @endphp
            @foreach ($commodity as $d)
                @if ($i%4 == 0) <div class="row"> @endif
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="commodity-item">
                                <div>
                                    <img class="img-fluid img-thumbnail img-lst-thumbnail mx-auto d-block mb-1" src="{{ $d->photo ? asset('img/commodity') . "/" . $d->photo : asset('img') . "/NO_IMAGE.png" }}">
                                </div>
                                <h5><a class="text-primary" href="/commodity/{{ $d->id }}/detail">{{ $d->name }}</a></h5>
                                <p>{{ $d->description }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                @if ($i%4 == 3 || $loop->last) </div> @endif
                @php $i++ @endphp
            @endforeach
        </div>
    @endif
    </div>
@stop