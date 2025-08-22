@extends('partials.template_admin')

@section('menu_content')
<h5>{{ $page_title2 }}</h5>
<a class="btn btn-primary" href="/admin/user/add"><i class="fas fa-plus"></i> {{ __('Tambah') }}</a>
<table class='table table-hover'>
    <thead>
    <tr>
        <th>No</th>
        <th>{{ __('Nama Pengguna') }}</th>
        <th>{{ __('Nama') }}</th>
        <th>{{ __('Peran') }}</th>
        <th>{{ __('Aksi') }}</th>
    </tr>
    </thead>
    <tbody>
        @foreach ($data as $d)
            <tr>
                <td>{{ ($data->currentPage() - 1) * $data->perPage() + $loop->iteration }}</td>
                <td><span id="chevron_{{ $d->id }}" class="chevron" title="{{ __('Klik untuk menampilkan/menyembunyikan detail pengguna') }}" onClick="toggleDetail('admin/user', {{ $d->id }})"><i class="fa fa-chevron-circle-down"></i></span> {{ $d->username }}</td>
                <td>{{ $d->name }}</td>
                <td>{{ ucwords($d->role) }}</td>
                <td>
                    <a href="/admin/user/{{ $d->id }}" class="btn btn-primary btn-sm" title="{{ __('Edit') }}"><i class="fas fa-pen"></i></a>
                    <a href="/admin/user/pass/{{ $d->id }}" class="btn btn-primary btn-sm" title="{{ __('Edit Password') }}"><i class="fas fa-lock"></i></a>
                    @if ($d->id != Auth::user()->id)
                    <form action="/admin/user/{{ $d->id }}" method="POST" class="d-inline">
                        @method('delete')
                        @csrf
                        <button class="btn btn-danger btn-sm" title="{{ __('Hapus') }}" onclick="return confirm('{{ __('Apakah anda yakin akan menghapus data?') }}')"><i class="fas fa-trash"></i></button>
                    </form>
                    @endif
                </td>
            </tr>
            <tr id="tr_{{ $d->id }}" style="display: none"><td id="td_{{ $d->id }}" class="td-detail" colspan="5">-</td></tr>
        @endforeach
    </tbody>
</table>
<div class="p-1 d-flex justify-content-end">
    {{ $data->links() }}
</div>
@stop

