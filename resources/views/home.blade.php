@extends('partials.template')

@section('menu_content')
    <div id="carouselHomepage" class="carousel slide" data-ride="carousel">
        <ol class="carousel-indicators">
            <li data-target="#carouselHomepage" data-slide-to="0" class="active"></li>
            <li data-target="#carouselHomepage" data-slide-to="1"></li>
            <li data-target="#carouselHomepage" data-slide-to="2"></li>
        </ol>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img class="d-block w-100" style="max-height: 300px" src="{{ asset('img') }}/cem-sagisman-S7cqMbqwD6o-unsplash.jpg" alt="First slide">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Data & Grafik</h5>
                    <p>Sistem Informasi Perhutanan Sosial dan Akses Lahan</p>
                </div>
            </div>
            <div class="carousel-item">
                <img class="d-block w-100" style="max-height: 300px" src="{{ asset('img') }}/imat-bagja-gumilar-jwTvCQQJXh0-unsplash.jpg" alt="Second slide">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Komoditas Daerah</h5>
                    <p>Sistem Informasi Perhutanan Sosial dan Akses Lahan</p>
                </div>
            </div>
            <div class="carousel-item">
                <img class="d-block w-100" style="max-height: 300px" src="{{ asset('img') }}/aldrin-rachman-pradana-k51kZBpbe0E-unsplash.jpg" alt="Third slide">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Galeri & Artikel</h5>
                    <p>Sistem Informasi Perhutanan Sosial dan Akses Lahan</p>
                </div>
            </div>
        </div>
        <a class="carousel-control-prev" href="#carouselHomepage" role="button" data-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="sr-only">Previous</span>
        </a>
        <a class="carousel-control-next" href="#carouselHomepage" role="button" data-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="sr-only">Next</span>
        </a>
    </div>
    <div id="dash-chart" class="mt-2">
        <div class="row">
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <div class="chart" style="min-height: 250px">
                            <canvas id="chart-kups" class="chart-dashboard"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <div class="chart" style="min-height: 250px">
                            <canvas id="chart-gender" class="chart-dashboard"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <div class="chart" style="min-height: 250px">
                            <canvas id="chart-kelembagaan" class="chart-dashboard"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

@section('customJS')
@parent
@if (session()->has('logout') && session('logout') == 'yes') islogout = true; @else islogout = false;@endif
@if (Auth::check() && Auth::user()->role == "admin") isadmin = true; @else isadmin = false; @endif
if (window.opener && (islogout || !isadmin)) { window.opener.location.href="/"; window.close(); }
genChart(7, '', 'chart-kups');
genChart(8, '', 'chart-gender');
genChart(10, '', 'chart-kelembagaan');
@stop