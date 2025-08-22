@extends('partials.template_admin')

@section('menu_content')
@php
    $cntshown = 0;
    // $cntshown_in = 0;
@endphp
<h5>{{ $page_title2 }}</h5>
<div class="card card-primary card-outline card-outline-tabs">
    <div class="card-header p-0 border-bottom-0">
        <ul class="nav nav-tabs" id="tabs-map" role="tablist">
            <li class="nav-item">
                <a class="nav-link @if (app('request')->input('tab') != 'interactive') active @endif" id="tab-query-tab" data-toggle="pill" href="#tab-query" role="tab" aria-controls="tab-query" aria-selected="true">{{ __('Akses Lahan') }}</a>
            </li>
            <li class="nav-item">
                <a class="nav-link @if (app('request')->input('tab') == 'interactive') active @endif" id="tab-interactive-tab" data-toggle="pill" href="#tab-interactive" role="tab" aria-controls="tab-interactive" aria-selected="false">{{ __('Peta Interaktif') }}</a>
            </li>
        </ul>
    </div>
    <div class="card-body">
        <div class="tab-content" id="tab-query-content">
            <div class="tab-pane fade @if (app('request')->input('tab') != 'interactive') show active @endif" id="tab-query" role="tabpanel" aria-labelledby="tab-query-tab">
                <div id="noteshown" class="alert alert-warning d-none"><i class="fas fa-edit"></i> {{ __('Terdapat lebih dari satu data spasial yang ditampilkan') }}</div>
                <a class="btn btn-primary" href="/admin/shpfile/add"><i class="fas fa-upload"></i> {{ __('Unggah') }}</a>
                <a class="btn btn-primary" href="/admin/shpfile/merge"><i class="fas fa-copy"></i> {{ __('Gabung') }}</a>
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>{{ __('Nama Tabel') }}</th>
                            <th>{{ __('Nama File SHP') }}</th>
                            <th>{{ __('Sumber') }}</th>
                            <th>{{ __('Regional') }}</th>
                            <th>{{ __('Ditampilkan') }}</th>
                            <th>{{ __('Aksi') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (count($data))
                        @foreach ($data as $d)
                        <tr>
                            {{-- <td>{{ ($data->currentPage() - 1) * $data->perPage() + $loop->iteration }}</td> --}}
                            <td>{{ $loop->iteration }}</td>
                            <td><span id="chevron_{{ $d->id }}" class="chevron" title="{{ __('Klik untuk menampilkan/menyembunyikan detail data spasial') }}" onclick="toggleDetail('admin/shpfile', {{ $d->id }})"><i class="fa fa-chevron-circle-down"></i></span> {{ $d->table_name }}</td>
                            <td>{{ $d->shp_filename }}</td>
                            <td>
                                @if ($d->source == 'merge')
                                    <i class="text-primary fas fa-copy" title="{{ __('Gabung') }}"></i>
                                @else
                                    <i class="text-primary fas fa-upload" title="{{ __('Unggah') }}"></i>
                                @endif
                            </td>
                            <td>
                                @if ($d->is_regional == 'yes')
                                    <i class="text-success fas fa-check" title="{{ __('Ya') }}"></i>
                                @else
                                    <i class="text-danger fas fa-times" title="{{ __('Tidak') }}"></i>
                                @endif
                            </td>
                            <td>
                                @if ($d->is_shown == 'yes')
                                    <i class="text-success fas fa-check" title="{{ __('Ya') }}"></i>
                                    @php $cntshown++; @endphp
                                @else
                                    <i class="text-danger fas fa-times" title="{{ __('Tidak') }}"></i>
                                @endif
                            </td>
                            <td>
                                <a href="/admin/shpfile/{{ $d->id }}" class="btn btn-primary btn-sm mt-1" title="{{ __('Edit') }}"><i class="fas fa-pen"></i></a>
                                <a class="btn btn-primary btn-sm mt-1" title="{{ __('Pratinjau') }}" onClick="previewSHP({{ $d->id }}, 'la')"><i class="fas fa-eye"></i></a>
                                <form action="/admin/shpfile/{{ $d->id }}" method="POST" class="d-inline">
                                    @method('delete')
                                    @csrf
                                    <button class="btn btn-danger btn-sm mt-1" title="{{ __('Hapus') }}" onclick="return confirm('{{ __('Apakah anda yakin akan menghapus data?') }}')"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        <tr id="tr_{{ $d->id }}" style="display: none"><td id="td_{{ $d->id }}" class="td-detail" colspan="7">-</td></tr>
                        @endforeach
                        @else
                        <tr><td colspan="7" style="text-align: center">--- {{ __('Tidak ada data') }} ---</td></tr>
                        @endif
                    </tbody>
                </table>
            </div>
            <div class="tab-pane fade @if (app('request')->input('tab') == 'interactive') show active @endif" id="tab-interactive" role="tabpanel" aria-labelledby="tab-interactive-tab">
                <div id="noteshown-interactive" class="alert alert-warning d-none"><i class="fas fa-edit"></i> {{ __('Terdapat lebih dari satu data spasial yang ditampilkan') }}</div>
                <a class="btn btn-primary" href="/admin/shpfile-in/add"><i class="fas fa-upload"></i> {{ __('Unggah') }}</a>
                {{-- <a class="btn btn-primary" href="/admin/shpfile-in/merge"><i class="fas fa-copy"></i> {{ __('Gabung') }}</a> --}}
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>{{ __('Nama Tabel') }}</th>
                            <th>{{ __('Nama File SHP') }}</th>
                            <th>{{ __('Sumber') }}</th>
                            <th>{{ __('Regional') }}</th>
                            <th>{{ __('Ditampilkan') }}</th>
                            <th>{{ __('Aksi') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (count($data2))
                        @foreach ($data2 as $d2)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $d2->table_name }}</td>
                            <td>{{ $d2->shp_filename }}</td>
                            <td>
                                @if ($d2->source == 'merge')
                                    <i class="text-primary fas fa-copy" title="{{ __('Gabung') }}"></i>
                                @else
                                    <i class="text-primary fas fa-upload" title="{{ __('Unggah') }}"></i>
                                @endif
                            </td>
                            <td>
                                @if ($d2->is_regional == 'yes')
                                    <i class="text-success fas fa-check" title="{{ __('Ya') }}"></i>
                                @else
                                    <i class="text-danger fas fa-times" title="{{ __('Tidak') }}"></i>
                                @endif
                            </td>
                            <td>
                                @if ($d2->is_shown == 'yes')
                                    <i class="text-success fas fa-check" title="{{ __('Ya') }}"></i>
                                    {{-- @php $cntshown_in++; @endphp --}}
                                @else
                                    <i class="text-danger fas fa-times" title="{{ __('Tidak') }}"></i>
                                @endif
                            </td>
                            <td>
                                <a href="/admin/shpfile-in/{{ $d2->id }}" class="btn btn-primary btn-sm mt-1" title="{{ __('Edit') }}"><i class="fas fa-pen"></i></a>
                                <a class="btn btn-primary btn-sm mt-1" title="{{ __('Pratinjau') }}" onClick="previewSHP({{ $d2->id }}, 'in')"><i class="fas fa-eye"></i></a>
                                <form action="/admin/shpfile-in/{{ $d2->id }}" method="POST" class="d-inline">
                                    @method('delete')
                                    @csrf
                                    <button class="btn btn-danger btn-sm mt-1" title="{{ __('Hapus') }}" onclick="return confirm('{{ __('Apakah anda yakin akan menghapus data?') }}')"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        <tr id="tr_in_{{ $d2->id }}" style="display: none"><td id="td_in_{{ $d2->id }}" class="td-detail" colspan="7">-</td></tr>
                        @endforeach
                        @else
                        <tr><td colspan="7" style="text-align: center">--- {{ __('Tidak ada data') }} ---</td></tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@stop

@section('customJS')
function previewSHP(id, type) {
    if (type == 'la')
        window.open("/admin/shpfile/" + id + "/preview?mode=all", "_blank", "width=850,height=501");
    else window.open("/admin/shpfile-in/" + id + "/preview?mode=all", "_blank", "width=850,height=501");
}
@if ($cntshown > 1) $("#noteshown").removeClass('d-none'); @endif
{{-- @if ($cntshown_in > 1) $("#noteshown-interactive").removeClass('d-none'); @endif --}}
@stop