@extends('partials.template_admin')

@section('menu_content')
<h5>{{ $page_title2 }}</h5>
<a class="btn btn-primary" href="/admin/chart/add"><i class="fas fa-plus"></i> {{ __('Tambah') }}</a>
<table class="table table-hover">
    <thead>
        <tr>
            <th>No</th>
            <th>{{ __('Nama Grafik') }}</th>
            <th>{{ __('Deskripsi') }}</th>
            <th>{{ __('Tipe') }}</th>
            <th>{{ __('Sumber Data (Tabular)') }}</th>
            <th>{{ __('Status') }}</th>
            <th style="width: 130px">{{ __('Aksi') }}</th>
        </tr>
    </thead>
    <tbody>
        @if (count($data))
        @foreach ($data as $d)
        <tr>
            <td>{{ ($data->currentPage() - 1) * $data->perPage() + $loop->iteration }}</td>
            <td>{{ $d->name }}</td>
            <td>{{ $d->description }}</td>
            <td>
                @switch($d->chart_type)
                    @case('pie') <i class="text-primary fas fa-chart-pie" title="Pie Chart"></i> @break
                    @case('line') <i class="text-primary fas fa-chart-line" title="Line Chart"></i> @break
                    @case('area') <i class="text-primary fas fa-chart-area" title="Area Chart"></i> @break
                    @case('bar') <i class="text-primary fas fa-chart-bar" title="Bar Chart"></i> @break
                    @case('stackbar') S <i class="text-primary fas fa-chart-bar" title="Stacked Bar Chart"></i> @break
                @endswitch
            </td>
            <td>{{ $d->mastertabular->name }}</td>
            <td>
                @if ($d->status == 'active')
                    <i class="text-success fas fa-check" title="{{ __('Aktif') }}"></i>
                @else
                    <i class="text-danger fas fa-times" title="{{ __('Tidak aktif') }}"></i>
                @endif
            </td>
            <td>
                <a href="/admin/chart/{{ $d->id }}" class="btn btn-primary btn-sm mt-1" title="{{ __('Edit') }}"><i class="fas fa-pen"></i></a>
                <a href="/admin/dchart/{{ $d->id }}" class="btn btn-info btn-sm mt-1" title="{{ __('Detail Grafik') }}"><i class="fas fa-list-ol"></i></a>
                <form action="/admin/chart/{{ $d->id }}" method="POST" class="d-inline">
                    @method('delete')
                    @csrf
                    <button class="btn btn-danger btn-sm mt-1" title="{{ __('Hapus Entri') }}" onclick="return confirm('{{ __('Apakah anda yakin akan menghapus data?') }}')"><i class="fas fa-trash"></i></button>
                </form>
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