@extends('partials.template_admin')

@section('menu_content')
<h5>{{ $page_title2 }}</h5>
<a class="btn btn-primary" href="/admin/infobox/add"><i class="fas fa-plus"></i> {{ __('Tambah') }}</a>
<table class="table table-hover">
    <thead>
        <tr>
            <th>No</th>
            <th>{{ __('Judul') }}</th>
            <th>{{ __('Sumber Data (Tabular)') }}</th>
            <th>{{ __('Detail Tabular') }}</th>
            <th style="width: 130px">{{ __('Aksi') }}</th>
        </tr>
    </thead>
    <tbody>
        @if (count($data))
            @foreach ($data as $d)
                <tr>
                    <td>{{ ($data->currentPage() - 1) * $data->perPage() + $loop->iteration }}</td>
                    <td>{{ $d->title }}</td>
                    <td>{{ $d->mastertabular->name }}</td>
                    <td>{{ $d->detailtabular->name }}</td>
                    <td>
                        <a href="/admin/infobox/{{ $d->id }}" class="btn btn-primary btn-sm mt-1" title="{{ __('Edit') }}"><i class="fas fa-pen"></i></a>
                        <form action="/admin/infobox/{{ $d->id }}" method="POST" class="d-inline">
                            @method('delete')
                            @csrf
                            <button class="btn btn-danger btn-sm mt-1" title="{{ __('Hapus Entri') }}" onclick="return confirm('{{ __('Apakah anda yakin akan menghapus data?') }}')"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @endforeach
        @else
            <tr><td colspan="5" style="text-align: center">--- {{ __('Tidak ada data') }} ---</td></tr>
        @endif
    </tbody>
</table>
<div class="p-1 d-flex justify-content-end">
    {{ $data->links() }}
</div>
@stop