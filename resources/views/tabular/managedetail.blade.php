@extends('partials.template')

@section('menu_content')
{{-- @dd($data) --}}
@php $i = 1 @endphp
<h5>{{ $master->name }}</h5>
<p>{{ $master->description }}</p>
<a class="btn btn-secondary" href="/tabular/manage" title="{{ __('Kembali') }}"><i class="fas fa-arrow-left"></i></a>
<a class="btn btn-primary" href="/tabular/manage/{{ $master->id }}/add"><i class="fas fa-plus"></i> {{ __('Tambah') }}</a>
<hr>
<table class="table table-hover" id="datatable-1">
    <thead>
        <tr>
            <th>No</th>
            @foreach ($detail as $dt)
            <th>{{ $dt->name }}</th>
            @php $i++ @endphp
            @endforeach
            <th>{{ __('Aksi') }}</th>
        </tr>
    </thead>
    <tbody>
        @if (count($data))
        @foreach ($data as $d)
        <tr @if ($d->status != 'published') class='bg-gray' @endif>
            <td>{{ $loop->iteration }}</td>
            @foreach ($detail as $dt)
            @php
                $field_name = strtolower(str_replace(str_split('\\/:*?"<>|(){}-'), '', str_replace(' ', '_', $dt->name)));
                $value = $d->$field_name;
                if ($dt->datatype == 'boolean') { if ($value == '1') $value = 'true'; else $value = 'false'; }
            @endphp
                <td>{{ $value }}</td>
            @endforeach
            <td>
                @if (Auth::user()->role == 'admin' || Auth::user()->id == $d->user_id)
                <a href="/tabular/manage/{{ $master->id }}/edit/{{ $d->id }}" class="btn btn-primary btn-sm mt-1" title="{{ __('Edit') }}"><i class="fas fa-pen"></i></a>
                <form action="/tabular/manage/{{ $master->id }}/delete/{{ $d->id }}" method="POST" class="d-inline">
                    @method('delete')
                    @csrf
                    <button class="btn btn-danger btn-sm mt-1" title="{{ __('Hapus Entri') }}" onclick="return confirm('{{ __('Apakah anda yakin akan menghapus data?') }}')"><i class="fas fa-trash"></i></button>
                </form>
                @endif
            </td>
        </tr>
        @endforeach
        @else
            <tr><td colspan="{{ $i+1 }}" style="text-align: center">--- {{ __('Tidak ada data') }} ---</td></tr>
        @endif
    </tbody>
</table>
@stop