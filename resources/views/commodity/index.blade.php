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
                            <img class="img-fluid img-thumbnail img-lst-thumbnail mx-auto d-block mb-1" src="{{ $d->photo ? asset('img/commodity') . "/" . $d->photo : asset('img') . "/NO_IMAGE.png" }}">
                        </div>
                        {{-- <h5>{{ $d->name }} <a class="text-primary" href="#" onclick="showCommodity({{ $d->id }})"><i class="fas fa-arrow-alt-circle-right" title="{{ __('Selengkapnya') }}"></i></a></h5> --}}
                        <h5><a class="text-primary" href="/commodity/{{ $d->id }}/detail">{{ $d->name }}</a></h5>
                        <p>{{ $d->description }}</p>
                        <span>{{ $d->kabkota->name }}, {{ $d->provinsi->name }}</span>
                    </div>
                </div>
            </div>
        </div>
        @if ($i%4 == 3 || $loop->last) </div> @endif
        @php $i++ @endphp
    @endforeach
@else
    <div style="text-align: center">--- {{ __('Tidak ada data') }} ---</div>
@endif
@stop