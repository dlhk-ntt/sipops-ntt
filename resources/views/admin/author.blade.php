@extends('partials.template_admin')

@section('menu_content')
<h5>{{ $page_title2 }}</h5>
<table class="table table-hover">
    <thead>
        <tr>
            <th>No</th>
            <th>{{ __('Nama Penulis') }}</th>
            <th>{{ __('Jumlah Artikel') }}</th>
            <th>{{ __('Aksi') }}</th>
        </tr>
    </thead>
    <tbody>
        @if (count($data))
        @foreach ($data as $d)
            <tr>
                <td>{{ ($data->currentPage() - 1) * $data->perPage() + $loop->iteration }}</td>
                <td>{{ $d->name }}</td>
                <td>{{ $d->cnt }} ({{ __('Dipublikasi') }}: {{ $d->cnt_published }}, {{ __('Baru') }}: {{ $d->cnt_new }})</td>
                <td><a class="btn btn-primary" href="/article/author/{{ $d->name }}" target="_blank" title="{{ __('Tampilkan') }}"><i class="fas fa-eye"></i></a></td>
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