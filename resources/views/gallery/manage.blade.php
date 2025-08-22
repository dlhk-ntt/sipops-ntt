@extends('partials.template')

@section('menu_content')
<a class="btn btn-primary" href="/gallery/"><i class="fas fa-list"></i> {{ __('Senarai') }}</a>
<a class="btn btn-primary" href="/gallery/manage/add"><i class="fas fa-plus"></i> {{ __('Tambah') }}</a>
<table class="table table-hover">
    <thead>
        <tr>
            <th>No</th>
            <th>{{ __('Judul') }}</th>
            <th>{{ __('Penulis') }}</th>
            <th>{{ __('Status') }}</th>
            <th>{{ __('Dipublikasi') }}</th>
            <th>{{ __('Aksi') }}</th>
        </tr>
    </thead>
    <tbody>
        @if (count($data))
        @foreach ($data as $d)
            <tr @if ($d->status != 'published') class='bg-gray' @endif>
                <td>{{ ($data->currentPage() - 1) * $data->perPage() + $loop->iteration }}</td>
                <td>{{ $d->title }}</td>
                <td>{{ $d->user->name }}</td>
                <td>{{ $d->status }}</td>
                <td>{{ $d->published_at }}</td>
                <td>
                    <a href="/gallery/manage/{{ $d->id }}" class="btn btn-primary btn-sm" title="{{ __('Edit') }}"><i class="fas fa-pen"></i></a>&nbsp;
                    <form action="/gallery/manage/{{ $d->id }}" method="POST" class="d-inline">
                        @method('delete')
                        @csrf
                        <button class="btn btn-danger btn-sm" title="{{ __('Hapus') }}" onclick="return confirm('{{ __('Apakah anda yakin akan menghapus data?') }}')"><i class="fas fa-trash"></i></button>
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