@extends('partials.template_admin')

@section('menu_content')
<h5>{{ $page_title2 }}</h5>
<table class="table table-hover">
    <thead>
        <tr>
            <th>No</th>
            <th>{{ __('Tanggal') }}</th>
            <th>{{ __('Nama') }}</th>
            <th>{{ __('Nama Perusahaan') }}</th>
            <th>{{ __('Jenis') }}</th>
            <th>{{ __('Aksi') }}</th>
        </tr>
    </thead>
    <tbody>
        @if (count($data))
        @foreach ($data as $d)
            @php
                switch ($d->type) {
                    case 'inforeq': $type = '<i class="fas fa-question-circle text-primary" title="'. __('Permintaan Informasi') .'">'; break;
                    case 'offer': $type = '<i class="fas fa-file text-success" title="'. __('Penawaran') .'">'; break;
                    case 'complaint': $type = '<i class="fas fa-exclamation-triangle text-danger" title="'. __('Keluhan') .'">'; break;
                }
            @endphp
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $d->created_at }}</td>
                <td>{{ $d->name }}</td>
                <td>{{ $d->company_name }}</td>
                <td>{!! $type !!}</td>
                <td>
                    <a href="/admin/inbox/{{ $d->id }}" class="btn btn-primary btn-sm mt-1" title="{{ __('Tampilkan') }}"><i class="fas fa-arrow-right"></i></a>
                </td>
            </tr>
        @endforeach
        @else
        <tr><td colspan="6" style="text-align: center">--- {{ __('Tidak ada data') }} ---</td></tr>
        @endif
    </tbody>
</table>
@stop