@extends('partials.template_admin')

@section('menu_content')
<h5>{{ $page_title2 }}</h5>
<a class="btn btn-secondary" href="/admin/referencedata" title="{{ __('Kembali') }}"><i class="fas fa-arrow-left"></i></a>
{{-- <a class="btn btn-primary" href="/admin/kpsgroup/add"><i class="fas fa-plus"></i> {{ __('Tambah') }}</a> --}}
<table class="table table-hover">
    <thead>
        <tr>
            <th>No</th>
            <th>{{ __('Nama Kabupaten/Kota') }}</th>
            <th>{{ __('Ibukota') }}</th>
            <th>{{ __('Provinsi') }}</th>
        </tr>
    </thead>
    <tbody>
        @if (count($data))
        @foreach ($data as $d)
        <tr>
            <td>{{ ($data->currentPage() - 1) * $data->perPage() + $loop->iteration }}</td>
            <td>{{ $d->name }}</td>
            <td>{{ $d->capital }}</td>
            <td>{{ $d->provinsi->name }}</td>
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