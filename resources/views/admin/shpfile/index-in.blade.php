@extends('partials.template_admin')

@section('menu_content')
@php
    $cntshown = 0;
    // $cntshown_in = 0;
@endphp
<h5>{{ $page_title2 }}</h5>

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
        @if (count($data))
        @foreach ($data as $d)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $d->table_name }}</td>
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
                    {{-- @php $cntshown_in++; @endphp --}}
                @else
                    <i class="text-danger fas fa-times" title="{{ __('Tidak') }}"></i>
                @endif
            </td>
            <td>
                <a href="/admin/shpfile-in/{{ $d->id }}" class="btn btn-primary btn-sm mt-1" title="{{ __('Edit') }}"><i class="fas fa-pen"></i></a>
                <a class="btn btn-primary btn-sm mt-1" title="{{ __('Pratinjau') }}" onClick="previewSHP({{ $d->id }}, 'in')"><i class="fas fa-eye"></i></a>
                <form action="/admin/shpfile-in/{{ $d->id }}" method="POST" class="d-inline">
                    @method('delete')
                    @csrf
                    <button class="btn btn-danger btn-sm mt-1" title="{{ __('Hapus') }}" onclick="return confirm('{{ __('Apakah anda yakin akan menghapus data?') }}')"><i class="fas fa-trash"></i></button>
                </form>
            </td>
        </tr>
        <tr id="tr_in_{{ $d->id }}" style="display: none"><td id="td_in_{{ $d->id }}" class="td-detail" colspan="7">-</td></tr>
        @endforeach
        @else
        <tr><td colspan="7" style="text-align: center">--- {{ __('Tidak ada data') }} ---</td></tr>
        @endif
    </tbody>
</table>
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