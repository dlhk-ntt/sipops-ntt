@extends('partials.template_admin')

@php
$menus = [
    [
        'name' => trans('Kategori Artikel'),
        'icon' => 'fa-list-ul',
        'url' => '/admin/category',
    ],[
        'name' => trans('Kelompok KPS'),
        'icon' => 'fa-address-card',
        'url' => '/admin/kpsgroup',
    ],[
        'name' => trans('Skema Perhutanan Sosial'),
        'icon' => 'fa-tree',
        'url' => '/admin/psscheme',
    ],
];
$i = 0;
@endphp

@section('menu_content')
<h5>{{ $page_title2 }}</h5>
@foreach ($data as $d)
    @if ($i%3 == 0) <div class="row"> @endif
    <div class="col-4">
        <a href="{{ $d['url'] }}" class="btn btn-primary form-control mb-3">
            <i class="fas {{ $d['icon'] }} nav-icon"></i> {{ $d['name'] }}
        </a>      
    </div>
    @if ($i%3 == 2 || $loop->last) </div> @endif
    @php $i++; @endphp
@endforeach
@stop