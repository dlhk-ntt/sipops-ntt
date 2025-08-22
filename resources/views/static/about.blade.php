@extends('partials.template')

@section('menu_content')
<div class="row mb-3" style="min-height: 150px">
    <div class="headline-img col-2">
        <img class="img-thumbnail img-fluid img-lst-thumbnail" src="{{ $data->logo ? asset('img') . "/" . $data->logo : asset('img') . "/NO_IMAGE.png" }}"/>
    </div>
    <div class="article-detail col-10">
        {{ $data->description }}
    </div>
</div>
<div class="row">
    <div class="col-6">
        <span class="d-block mb-2"><i class="fas fa-phone-alt"></i>&nbsp;&nbsp;{{ __('No. Telepon') }}:&nbsp;&nbsp;{{ $data->phone }}</span>
        <span class="d-block mb-2"><i class="fab fa-whatsapp"></i>&nbsp;&nbsp;{{ __('No. WhatsApp') }}:&nbsp;&nbsp;{{ $data->whatsapp }}</span>
        <span class="d-block mb-2"><i class="fas fa-envelope"></i>&nbsp;&nbsp;{{ __('Email') }}:&nbsp;&nbsp;{{ $data->email }}</span>
        <span class="d-block mb-2"><i class="fab fa-youtube"></i>&nbsp;&nbsp;{{ __('Link Kanal YouTube') }}:&nbsp;&nbsp;{{ $data->youtube }}</span>
    </div>
    <div class="col-6">
        <span class="d-block mb-2"><i class="fab fa-facebook"></i>&nbsp;&nbsp;{{ __('Link Facebook') }}:&nbsp;&nbsp;{{ $data->facebook }}</span>
        <span class="d-block mb-2"><i class="fab fa-twitter"></i>&nbsp;&nbsp;{{ __('Akun Twitter') }}:&nbsp;&nbsp;{{ $data->twitter }}</span>
        <span class="d-block mb-2"><i class="fab fa-instagram"></i>&nbsp;&nbsp;{{ __('Akun Instagram') }}:&nbsp;&nbsp;{{ $data->instagram }}</span>
        <span class="d-block mb-2"><i class="fab fa-tiktok"></i>&nbsp;&nbsp;{{ __('Akun TikTok') }}:&nbsp;&nbsp;{{ $data->tiktok }}</span>
    </div>
</div>
@stop