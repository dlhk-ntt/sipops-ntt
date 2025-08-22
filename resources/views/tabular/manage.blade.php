@extends('partials.template')

@section('menu_content')
<a class="btn btn-primary" href="/tabular/"><i class="fas fa-list"></i> {{ __('Senarai') }}</a>
<table class="table table-hover">
    <thead>
        <th>No</th>
        <th>{{ __('Nama Tabular') }}</th>
        <th>{{ __('Deskripsi') }}</th>
        <th>{{ __('Aksi') }}</th>
    </thead>
    <tbody>
        @if (count($data))
        @foreach ($data as $d)
        <tr>
            <td>{{ ($data->currentPage() - 1) * $data->perPage() + $loop->iteration }}</td>
            <td>{{ $d->name }}</td>
            <td>{{ $d->description }}</td>
            <td>
                <a href="/tabular/manage/{{ $d->id }}" class="btn btn-primary btn-sm mt-1" title="{{ __('Tampilkan') }}"><i class="fas fa-arrow-right"></i></a>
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