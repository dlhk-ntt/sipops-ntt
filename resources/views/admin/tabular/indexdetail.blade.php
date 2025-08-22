@extends('partials.template_admin')

@section('menu_content')
<h5>{{ $page_title2 }}</h5>
<p>{{ __('Nama Master Tabular') }}: <strong>{{ $data->name }}</strong></p>
<a class="btn btn-secondary" href="/admin/tabular" title="{{ __('Kembali') }}"><i class="fas fa-arrow-left"></i></a>
<button type="button" class="btn btn-primary" onClick="location.href='/admin/dtabular/{{ $data->id }}/add'" @if ($data->is_generated == 'yes') disabled @endif><i class="fas fa-plus"></i> {{ __('Tambah') }}</button>
<button type="button" class="btn btn-primary" onClick="location.href='/admin/dtabular/{{ $data->id }}/order'" @if ($data->is_generated == 'yes') disabled @endif><i class="fas fa-sort-numeric-down"></i> {{ __('Susun Urutan') }}</button>
<table class="table table-hover">
    <thead>
        <tr>
            <th>No</th>
            <th>{{ __('Nama Detail Tabular') }}</th>
            <th>{{ __('Tipe Data') }}</th>
            <th>{{ __('No. Urut') }}</th>
            <th>{{ __('Kolom Kunci') }}</th>
            <th>{{ __('Status') }}</th>
            <th>{{ __('Aksi') }}</th>
        </tr>
    </thead>
    <tbody>
        @if (count($detail))
        @foreach ($detail as $dt)
        <tr>
            <td>{{ ($detail->currentPage() - 1) * $detail->perPage() + $loop->iteration }}</td>
            <td>{{ $dt->name }}</td>
            <td>{{ $dt->datatype }}</td>
            <td>{{ $dt->order }}</td>
            <td>
                @if ($dt->keyfield == 'yes')
                    <i class="text-success fas fa-check" title="{{ __('Ya') }}"></i>
                @else
                    <i class="text-danger fas fa-times" title="{{ __('Tidak aktif') }}"></i>
                @endif
            </td>
            <td>
                @if ($dt->status == 'active')
                    <i class="text-success fas fa-check" title="{{ __('Aktif') }}"></i>
                @else
                    <i class="text-danger fas fa-times" title="{{ __('Tidak aktif') }}"></i>
                @endif
            </td>
            <td>
                <button type="button" class="btn btn-primary btn-sm mt-1" onClick="location.href='/admin/dtabular/{{ $data->id }}/{{ $dt->id }}'" title="{{ __('Edit') }}" @if ($data->is_generated == 'yes') disabled @endif><i class="fas fa-pen"></i></button>
                <form action="/admin/dtabular/{{ $data->id }}/{{ $dt->id }}" method="POST" class="d-inline">
                    @method('delete')
                    @csrf
                    <button class="btn btn-danger btn-sm mt-1" title="{{ __('Hapus') }}" onclick="return confirm('{{ __('Apakah anda yakin akan menghapus data?') }}')" @if ($data->is_generated == 'yes') disabled @endif><i class="fas fa-trash"></i></button>
                </form>
            </td>
        </tr>
        @endforeach
        @else
        <tr><td colspan="7" style="text-align: center">--- {{ __('Tidak ada data') }} ---</td></tr>
        @endif
    </tbody>
</table>
<div class="p-1 d-flex justify-content-end">
    {{ $detail->links() }}
</div>
@stop