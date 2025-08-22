@extends('partials.template_admin')

@section('menu_content')
<h5>{{ $page_title2 }}</h5>
<table class='table table-hover'>
    <thead>
        <tr>
            <th rowspan="2">No</th>
            <th rowspan="2">{{ __('Kelompok Data') }}</th>
            <th rowspan="2">{{ __('Jenis') }}</th>
            <th colspan="2">{{ __('Diinput') }}</th>
            <th rowspan="2">{{ __('Status') }}</th>
            <th colspan="2">{{ __('Divalidasi') }}</th>
            <th rowspan="2">{{ __('Aksi') }}</th>
        </tr>
        <tr>
            <th>{{ __('Oleh') }}</th>
            <th>{{ __('Pada') }}</th>
            <th>{{ __('Oleh') }}</th>
            <th>{{ __('Pada') }}</th>
        </tr>
    </thead>
    <tbody>
        {{-- @dd($data) --}}
        @if (count($data))
        @foreach ($data as $d)
        @php
            switch ($d->data_group) {
                case 'tabular': $data_group = '<i class="fas fa-table text-info" title="'. __('Tabular') .'"></i>'; break;
                case 'artikel': $data_group = '<i class="fas fa-newspaper text-info" title="'. __('Artikel') .'"></i>'; break;
                case 'komoditas': $data_group = '<i class="fas fa-exchange-alt text-info" title="'. __('Komoditas') .'"></i>'; break;
                case 'galeri': $data_group = '<i class="fas fa-photo-video text-info" title="'. __('Galeri') .'"></i>'; break;
            }
            switch ($d->type) {
                case 'insert': $type = '<i class="fas fa-plus text-primary" title="Insert"></i>'; break;
                case 'update': $type = '<i class="fas fa-edit text-primary" title="Update"></i>'; break;
                case 'delete': $type = '<i class="fas fa-trash text-danger" title="Delete"></i>'; break;
            }
            switch ($d->status) {
                case 'new': $status = '<i class="fas fa-sticky-note text-primary" title="'. __('Baru') .'"></i>'; break;
                case 'approved': $status = '<i class="fas fa-check-circle text-success" title="'. __('Disetujui') .'"></i>'; break;
                case 'unapproved': $status = '<i class="fas fa-times-circle text-danger" title="'. __('Tidak Disetujui') .'"></i>'; break;
            }
        @endphp
        <tr>
            <td>{{ ($data->currentPage() - 1) * $data->perPage() + $loop->iteration }}</td>
            <td>{!! $data_group !!}</td>
            <td>{!! $type !!}</td>
            <td>{{ $d->user_inputt->name }}</td>
            <td>{{ $d->inputted_at }}</td>
            <td>{!! $status !!}</td>
            <td>{{ ($d->validator ? $d->validatorr->name : '') }}</td>
            <td>{{ ($d->validated_at ? $d->validated_at : '') }}</td>
            <td>
                <a href="/admin/validation/{{ $d->id }}" class="btn btn-primary btn-sm mt-1" title="{{ __('Tampilkan') }}"><i class="fas fa-arrow-right"></i></a>
            </td>
        </tr>
        @endforeach
        @else
        <tr><td colspan="8" style="text-align: center">--- {{ __('Tidak ada data') }} ---</td></tr>
        @endif
    </tbody>
</table>
<div class="p-1 d-flex justify-content-end">
    {{ $data->links() }}
</div>
@stop