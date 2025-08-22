@extends('partials.template')

@section('menu_content')
<a class="btn btn-secondary" href="#" title="{{ __('Kembali') }}"><i class="fas fa-arrow-left" onclick="history.back()"></i></a>
@php $phone = ($data->contact_person_phone[0] == 0 ? '62' . substr($data->contact_person_phone, 1) : $data->contact_person_phone) @endphp
<div class="row p-1">
    <div class="col-lg-4 p-2">
        <div class="border d-flex align-items-center justify-content-center h-100" style=" text-align: center">
            <div>
                <a href="{{ $data->photo ? asset('img/commodity') . "/" . $data->photo : asset('img') . "/NO_IMAGE.png" }}" target="_blank"><img class="img-fluid img-dtl-commodity mx-auto d-block mb-1" src="{{ $data->photo ? asset('img/commodity') . "/" . $data->photo : asset('img') . "/NO_IMAGE.png" }}"></a>
            </div>
        </div>
    </div>
    <div class="col-lg-8 p-2">
        <table class="table table-borderless">
            <tr>
                <td colspan="2"><h5>{{ $data->name }}</h5></td>        
            </tr>
            <tr>
                <td colspan="2">{{ $data->description }}</td>
            </tr>
            <tr>
                <td style="width: 200px">{{ __('Nama Kelompok') }}</td>
                <td>: {{ $data->group_name }}</td>
            </tr>
            <tr>
                <td>{{ __('Surat Keputusan PS') }}</td>
                <td>: {{ $data->sk_ps }}</td>
            </tr>
        </table>
    </div>
</div>
<div class="border row mt-3 p-1 align-items-baseline">
    <div class="col-lg-5 p-2">
        {{ __('Jumlah Produksi') }} : {{ number_format($data->production_amount, 0, ',', '.') }} {{ $data->unit_name }}
    </div>
    <div class="col-lg-4 p-2">
        {{ __('Harga Satuan') }} : {{ number_format($data->unit_price, 0, ',', '.') }}
    </div>
    <div class="col-md-3 p-2">{{ __('Nilai Ekonomi') }} : <span id="span_ecovalue">{{ number_format($data->economic_value, 0, ',', '.') }}</span></div>
</div>
<div class="border row mt-3 p-1">
    <div class="col-lg-3 p-2">
        {{ __('Provinsi') }} : {{ $data->provinsi->name }}
    </div>
    <div class="col-lg-3 p-2">
        {{ __('Kabupaten/Kota') }} : {{ $data->kabkota->name }}
    </div>
    <div class="col-lg-3 p-2">
        {{ __('Kecamatan') }} : {{ $data->kecamatan }}
    </div>
    <div class="col-lg-3 p-2">
        {{ __('Kelurahan') }} : {{ $data->kelurahan }}
    </div>
    <div class="col-lg-12 p-2">
        {{ __('Alamat') }} : {{ $data->address }}
    </div>
</div>
<div class="border row mt-3 p-1">
    <div class="col-lg-4 p-2">
        {{ __('Narahubung') }} : {{ $data->contact_person }}
    </div>
    <div class="col-lg-4 p-2">
        {{ __('Email') }} : {{ $data->contact_person_email }} | <button type="button" class="btn btn-primary btn-sm" onclick="window.open('mailto:{{ $data->contact_person_email }}', '_blank')" @if (!$data->contact_person_email || $data->contact_person_email == '-') disabled @endif title="{{ __('Hubungi melalui email') }}"><i class="fas fa-envelope"></i></button>
    </div>
    <div class="col-lg-4 p-2">
        {{ __('No. Telepon') }} : {{ $data->contact_person_phone }} | <button type="button" class="btn btn-primary btn-sm" onclick="window.open('https://api.whatsapp.com/send/?phone={{ $phone }}', '_blank')" @if (!$data->is_phone_wa) disabled @endif title="{{ __('Hubungi melalui WhatsApp') }}"><i class="fab fa-whatsapp"></i></button>
    </div>
</div>
@stop