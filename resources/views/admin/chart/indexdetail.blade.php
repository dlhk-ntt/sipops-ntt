@extends('partials.template_admin')

@section('menu_content')
<h5>{{ $page_title2 }}</h5>
<p>{{ __('Nama Master Grafik') }}: <strong>{{ $master->name }}</strong></p>
<p>{{ __('Sumber Data (Tabular)') }}: <strong>{{ $master->mastertabular->name }}</strong></p>
<a class="btn btn-secondary" href="/admin/chart" title="{{ __('Kembali') }}"><i class="fas fa-arrow-left"></i></a>
<button type="button" class="btn btn-primary" onClick="location.href='/admin/dchart/{{ $master->id }}/add'"><i class="fas fa-plus"></i> {{ __('Tambah') }}</button>
<table class="table table-hover">
    <thead>
        <tr>
            <th>No</th>
            <th>{{ __('Nama Kolom Tabular') }}</th>
            <th>{{ __('Tipe Data') }}</th>
            <th>{{ __('Sumbu') }}</th>
            <th>{{ __('Tampilkan Jumlah Nilai') }}</th>
            <th>{{ __('Aksi') }}</th>
        </tr>
    </thead>
    <tbody>
        @if (count($detail))
        @foreach ($detail as $dt)
        <tr>
            <td>{{ ($detail->currentPage() - 1) * $detail->perPage() + $loop->iteration }}</td>
            <td>{{ $dt->detailtabular->name }}</td>
            <td>{{ $dt->detailtabular->datatype }}</td>
            <td>{{ $dt->axis }}</td>
            <td>
                @if ($dt->sum_value == 'yes')
                    <i class="text-success fas fa-check" title="{{ __('Ya') }}"></i>
                @else
                    <i class="text-danger fas fa-times" title="{{ __('Tidak aktif') }}"></i>
                @endif
            </td>
            <td>
                <button type="button" class="btn btn-primary btn-sm mt-1" onClick="location.href='/admin/dchart/{{ $master->id }}/{{ $dt->id }}'" title="{{ __('Edit') }}"><i class="fas fa-pen"></i></button>
                <form action="/admin/dchart/{{ $master->id }}/{{ $dt->id }}" method="POST" class="d-inline">
                    @method('delete')
                    @csrf
                    <button class="btn btn-danger btn-sm mt-1" title="{{ __('Hapus') }}" onclick="return confirm('{{ __('Apakah anda yakin akan menghapus data?') }}')"><i class="fas fa-trash"></i></button>
                </form>
            </td>
        </tr>
        @endforeach
        @else
        <tr><td colspan="6" style="text-align: center">--- {{ __('Tidak ada data') }} ---</td></tr>
        @endif
    </tbody>
</table>
@stop