@extends('partials.template')

@section('customCSSLibrary')
<meta name="csrf-token" content="{{ csrf_token() }}">
@stop

@section('menu_content')
<div class="card-body">
    @if (count($data))
    @foreach ($data as $d)
    @php
        switch ($d['type']) {
            case 'insert': case 'update': case 'delete':
                if ($d['data_group'] == 'inbox')
                    $btn = 'href="#" onclick="openInbox('.$d['validation'].')"';
                else $btn = 'href="#" onclick="openValidation('.$d['validation'].')"';
                break;
            case 'validate-insert': case 'validate-update': case 'validate-delete':
                $val_prm = json_decode($d['validation_param']);
                switch ($d['data_group']) {
                    case 'tabular': $btn = 'href="/tabular/'.$val_prm->tabular.'/detail" target="_blank"'; break;
                    case 'artikel':
                        if ($d['type'] == 'validate-delete')
                            $btn = 'href="/article/author/'.Auth::user()->name.'" target="_blank"';
                        else $btn = 'href="/article/'.$val_prm->detail->slug.'" target="_blank"';
                        break;
                    case 'komoditas':
                        if ($d['type'] == 'validate-delete')
                            $btn = 'href="/commodity/'.$val_prm->detail->type.'" target="_blank"';
                        else $btn = 'href="/commodity/'.$val_prm->id.'/detail" target="_blank"';
                        break;
                    case 'galeri':
                        if ($d['type'] == 'validate-delete')
                            $btn = 'href="/gallery/" target="_blank"';
                        else $btn = 'href="/gallery/'.$val_prm->detail->slug.'" target="_blank"';
                        break;
                }
                break;
        }
    @endphp
    <div class="notif-item callout {{ (!$d['seen'] ? 'callout-info' : '') }}">
        <span>{!! $d['msg'] !!}</span><br>
        <small class="text-secondary">{{ __('Pada') }}: {{ $d['timestamp'] }}</small>
        <span class="float-right">
            {{-- <a class="btn btn-primary btn-sm" title="{{ __('Tampilkan') }}" href="/notification/{{ $d['id'] }}"><i class="fas fa-angle-double-right"></i></a> --}}
            <a class="btn btn-primary btn-sm text-white" title="{{ __('Tampilkan') }}" {!! $btn !!}><i class="fas fa-angle-double-right"></i></a>
        </span>
    </div>
    @endforeach
    @else
    <div class="notif-item callout text-center">--- {{ __('Tidak ada data') }} ---</div>
    @endif
</div>
<input type="hidden" id="ids" name="ids" value="{{ $ids }}">
@stop

@section('customJS')
setTimeout(function() { setNotificationSeen(); }, 3000);
@stop