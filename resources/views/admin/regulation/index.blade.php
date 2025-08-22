@extends('partials.template_admin')

@section('menu_content')
<h5>{{ $page_title2 }}</h5>
<a class="btn btn-primary" href="/admin/regulation/add"><i class="fas fa-plus"></i> {{ __('Tambah') }}</a>
<table class="table table-hover">
    <thead>
        <tr>
            <th>No</th>
            <th>{{ __('Nama Regulasi') }}</th>
            <th>{{ __('Deskripsi') }}</th>
            <th>{{ __('Aksi') }}</th>
        </tr>
    </thead>
    <tbody>
        @if (count($data))
            @foreach ($data as $d)
            <tr>
                <td>{{ ($data->currentPage() - 1) * $data->perPage() + $loop->iteration }}</td>
                <td>{{ $d->name }}</td>
                <td>{{ $d->description }}</td>
                <td>
                    <a href="/regulation/{{ $d->id }}" target="_blank" class="btn btn-primary btn-sm" title="{{ __('Tampilkan') }}"><i class="fas fa-eye"></i></a>
                    <a href="/admin/regulation/{{ $d->id }}" class="btn btn-primary btn-sm" title="{{ __('Edit') }}"><i class="fas fa-pen"></i></a>
                    <form action="/admin/regulation/{{ $d->id }}" method="POST" class="d-inline">
                        @method('delete')
                        @csrf
                        <button class="btn btn-danger btn-sm" title="{{ __('Hapus') }}" onclick="return confirm('{{ __('Apakah anda yakin akan menghapus data?') }}')"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
            @endforeach
        @else
            <tr><td colspan="4" style="text-align: center">--- {{ __('Tidak ada data') }} ---</td></tr>
        @endif
    </tbody>
</table>
<div class="p-1 d-flex justify-content-end">
    {{ $data->links() }}
</div>
@stop