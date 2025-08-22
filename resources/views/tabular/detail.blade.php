@extends('partials.template')

@section('menu_content')
@php $i = 1 @endphp
<h5>{{ $master->name }}</h5>
<p>{{ $master->description }}</p>
<a class="btn btn-secondary" href="/tabular" title="{{ __('Kembali') }}"><i class="fas fa-arrow-left"></i></a>
<hr>
<table class="table table-hover" id="datatable-1">
    <thead>
        <tr>
            <th>No</th>
            @foreach ($detail as $dt)
            <th>{{ $dt->name }}</th>
            @php $i++ @endphp
            @endforeach
        </tr>
    </thead>
    <tbody>
        @if (count($data))
        @foreach ($data as $d)
        <tr>
            <td>{{ $loop->iteration }}</td>
            @foreach ($detail as $dt)
            @php
                $field_name = strtolower(str_replace(str_split('\\/:*?"<>|(){}-'), '', str_replace(' ', '_', $dt->name)));
                $value = $d->$field_name;
                if ($dt->datatype == 'boolean') { if ($value == '1') $value = 'true'; else $value = 'false'; }
            @endphp
                <td>{{ $value }}</td>
            @endforeach
        </tr>
        @endforeach
        @else
            <tr><td colspan="{{ $i }}" style="text-align: center">--- {{ __('Tidak ada data') }} ---</td></tr>
        @endif
    </tbody>
</table>
@stop