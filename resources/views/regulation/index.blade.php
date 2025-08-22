@extends('partials.template')

@section('menu_content')
<p>Berikut ini ditampilkan beberapa regulasi yang menjadi dasar pelaksanaan program Perhutanan Sosial.</p>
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
                <td>{{ $loop->iteration }}</td>
                <td>{{ $d->name }}</td>
                <td>{{ $d->description }}</td>
                <td><a href="/regulation/{{ $d->id }}" target="_blank" class="btn btn-primary btn-sm" title="{{ __('Tampilkan') }}"><i class="fas fa-eye"></i></a></td>
            </tr>
            @endforeach
        @else
            <tr><td colspan="4" style="text-align: center">--- {{ __('Tidak ada data') }} ---</td></tr>
        @endif
    </tbody>
</table>
@stop