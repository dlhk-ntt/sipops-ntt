@extends('partials.template')

@section('menu_content')
<a class="btn btn-primary" href="/commodity/manage/add"><i class="fas fa-plus"></i> {{ __('Tambah') }}</a>
<table class="table table-hover">
    <thead>
        <th>No</th>
        <th>{{ __('Nama Komoditas') }}</th>
        <th>{{ __('Jenis') }}</th>
        <th>{{ __('Deskripsi') }}</th>
        <th>{{ __('Status') }}</th>
        <th>{{ __('Aksi') }}</th>
    </thead>
    <tbody>
        @if (count($data))
        @foreach ($data as $d)
        <tr @if ($d->status != 'published') class='bg-gray' @endif>
            <td>{{ ($data->currentPage() - 1) * $data->perPage() + $loop->iteration }}</td>
            <td>{{ $d->name }}</td>
            <td>{{ ($d->type == 'hhk' ? __('Hasil Hutan Kayu') : __('Hasil Hutan Bukan Kayu')) }}</td>
            <td>{{ $d->description }}</td>
            <td>{{ $d->status }}</td>
            <td>
                @if (Auth::user()->role == 'admin' || Auth::user()->id == $d->user_id)
                <a href="/commodity/{{ $d->id }}/detail" class="btn btn-primary btn-sm mt-1" target="_blank" title="{{ __('Tampilkan') }}"><i class="fas fa-eye"></i></a>
                <a href="/commodity/manage/{{ $d->id }}" class="btn btn-primary btn-sm mt-1" title="{{ __('Edit') }}"><i class="fas fa-pen"></i></a>
                <form action="/commodity/manage/{{ $d->id }}" method="POST" class="d-inline">
                    @method('delete')
                    @csrf
                    <button class="btn btn-danger btn-sm mt-1" title="{{ __('Hapus') }}" onclick="return confirm('{{ __('Apakah anda yakin akan menghapus data?') }}')"><i class="fas fa-trash"></i></button>
                </form>
                @endif
            </td>
        </tr>   
        @endforeach
        @else
        <tr><td colspan="6" style="text-align: center">--- {{ __('Tidak ada data') }} ---</td></tr>
        @endif
    </tbody>
</table>
<div class="p-1 d-flex justify-content-end">
    {{ $data->links() }}
</div>
@stop