@extends('partials.template')

@section('menu_content')
@php $i = 1 @endphp
<h5>{{ $master->name }}</h5>
@if (strlen($master->description)) <p>{{ $master->description }}</p> @endif
<a class="btn btn-secondary" href="/tabular?tab=thematic" title="{{ __('Kembali') }}"><i class="fas fa-arrow-left"></i></a>
<hr>
<table class="table table-hover" id="datatable-1">
    <thead>
        <tr>
            <th>No</th>
            @foreach ($colnames as $c)
            <th>{{ $c }}</th>
            @php $i++ @endphp
            @endforeach
        </tr>
    </thead>
    <tbody>
        @if (count($data))
        @foreach ($data as $d)
        <tr>
            <td>{{ $loop->iteration }}</td>
            @foreach ($d as $d2)
                <td>{{ $d2 }}</td>
            @endforeach
        </tr>
        @endforeach
        @else
            <tr><td colspan="{{ $i }}" style="text-align: center">--- {{ __('Tidak ada data') }} ---</td></tr>
        @endif
    </tbody>
</table>
@stop