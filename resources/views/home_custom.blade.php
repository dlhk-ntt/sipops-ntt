@extends('partials.template')

@section('dashboard_menu')
@php
    $lstCarousel = json_decode($data->carousel);
    $lstInfobox = json_decode($data->infobox);
    $idxInfobox = 0;
    $genInfobox = '';
    $lstChart = json_decode($data->chart);
    $idxChart = 0;
    $genChart = '';
    $lstArticle = json_decode($data->article);
    $idxArticle = 0;
    $genArticle = '';
@endphp
{{-- Carousel --}}
<div class="row">
    <div class="col-lg">
        <div id="carouselHomepage" class="carousel slide" data-ride="carousel">
            @if (count($lstCarousel))
                <ol class="carousel-indicators">
                    @for ($i=0; $i<count($lstCarousel); $i++)
                        <li data-target="#carouselHomepage" data-slide-to="{{ $i }}" @if ($i==0) class="active" @endif></li>
                    @endfor
                </ol>
                <div class="carousel-inner">
                    @foreach ($lstCarousel as $car)
                        <div class="carousel-item @if ($loop->first) active @endif">
                            <img class="d-block w-100" style="max-height: 400px" src="{{ asset('img/carousel') }}/{{ $car->file }}">
                            <div class="carousel-caption d-block text-center overlay dark">
                                <h5><strong><a href="{{ $car->url }}" class="text-white">{{ $car->title }}</a></strong></h5>
                                <p>{{ $car->description }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
                <a class="carousel-control-prev" href="#carouselHomepage" role="button" data-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="sr-only">Previous</span>
                </a>
                <a class="carousel-control-next" href="#carouselHomepage" role="button" data-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="sr-only">Next</span>
                </a>
            @else
                <ol class="carousel-indicators">
                    <li data-target="#carouselHomepage" data-slide-to="0" class="active"></li>
                </ol>
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img class="d-block w-100" style="max-height: 300px" src="{{ asset('img') }}/cem-sagisman-S7cqMbqwD6o-unsplash.jpg">
                        <div class="carousel-caption d-none d-md-block">
                            <h5>Data & Grafik</h5>
                            <p>Sistem Informasi Perhutanan Sosial dan Akses Lahan</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
<br>
{{-- Infobox --}}
@if (count($lstInfobox))
<div class="row">
    <div class="col-lg">
        <div class="card">
            <div class="card-body">
                <div id="dash-infobox" class="mt-2">
                    <h5>{{ __('Kotak Info') }}</h5>
                    <hr>
                    <div class="row">
                        @foreach ($lstInfobox as $i)
                            @php
                                $idxInfobox++;
                                $genInfobox .= 'genInfobox(' . $i . ', "", "infobox-' . $idxInfobox . '");';
                            @endphp
                            <div class="col-md-3">
                                <div id="infobox-{{ $idxInfobox }}" class="small-box infobox" style="min-height: 100px"></div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
{{-- Chart --}}
@if (count($lstChart))
<div class="row">
    <div class="col-lg">
        <div class="card">
            <div class="card-body">
                <div id="dash-chart" class="mt-2">
                    <h5>{{ __('Grafik') }}</h5>
                    <hr>
                    <div class="row">
                        @foreach ($lstChart as $c)
                            @php
                                $idxChart++;
                                $genChart .= 'genChart(' . $c . ', "", "chart-' . $idxChart . '");';
                            @endphp
                            <div class="col-lg-6">
                                <div class="chart" style="min-height: 300px">
                                    <canvas id="chart-{{ $idxChart }}" class="item-dashboard"></canvas>
                                    <a class="icraf-orange" href="/chart/{{ $c }}/detail">{{ __('Selengkapnya') }}</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
{{-- Article --}}
@if (count($lstArticle))
<div class="row">
    <div class="col-lg">
        <div id="dash-article" class="mt-2">
            <div class="card">
                <div class="card-body">
                    <h5>{{ __('Artikel') }}</h5>
                    <hr>
                    <div class="row">
                        @foreach ($lstArticle as $a)
                            @php
                                $idxArticle++;
                                $genArticle .= 'genDashboardArticle(' . $a . ', "article-' . $idxArticle . '");';
                            @endphp
                            <div class="col-lg-4">
                                <div id="article-{{ $idxArticle }}" class="article" style="min-height: 300px"></div>
                            </div>
                            @if ($idxArticle % 3 == 0 && $idxArticle != count($lstArticle))
                            </div><hr><div class="row">
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@stop

@section('customJS')
@parent
@if (session()->has('logout') && session('logout') == 'yes') islogout = true; @else islogout = false;@endif
@if (Auth::check() && Auth::user()->role == "admin") isadmin = true; @else isadmin = false; @endif
if (window.opener && (islogout || !isadmin)) { window.opener.location.href="/"; window.close(); }
eval('{!! $genInfobox !!}')
eval('{!! $genChart !!}')
eval('{!! $genArticle !!}')
@stop