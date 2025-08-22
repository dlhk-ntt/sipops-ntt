@extends('partials.template_admin')

@section('menu_content')
<h5>{{ $page_title2 }}</h5>
<div class="card card-primary card-outline card-outline-tabs">
    <div class="card-header p-0 border-bottom-0">
        <ul class="nav nav-tabs" id="tabs-tabular" role="tablist">
            <li class="nav-item">
                <a class="nav-link @if (app('request')->input('tab') != 'thematic') active @endif" id="tab-main-tab" data-toggle="pill" href="#tab-main" role="tab" aria-controls="tab-main" aria-selected="true">{{ __('Tabular Utama') }}</a>
            </li>
            <li class="nav-item">
                <a class="nav-link @if (app('request')->input('tab') == 'thematic') active @endif" id="tab-thematic-tab" data-toggle="pill" href="#tab-thematic" role="tab" aria-controls="tab-thematic" aria-selected="false">{{ __('Tabular Tematik') }}</a>
            </li>
        </ul>
    </div>
    <div class="card-body">
        <div class="tab-content" id="tab-main-content">
            <div class="tab-pane fade @if (app('request')->input('tab') != 'thematic') show active @endif" id="tab-main" role="tabpanel" aria-labelledby="tab-main-tab">
                <a class="btn btn-primary" href="/admin/tabular/add"><i class="fas fa-plus"></i> {{ __('Tambah') }}</a>
                <hr>
                <table class="table table-hover datatable-v">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>{{ __('Nama Tabular') }}</th>
                            <th>{{ __('Deskripsi') }}</th>
                            <th>{{ __('Digenerate') }}</th>
                            <th>{{ __('Status') }}</th>
                            <th style="width: 130px">{{ __('Aksi') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (count($data))
                        @foreach ($data as $d)
                        <tr>
                            {{-- <td>{{ ($data->currentPage() - 1) * $data->perPage() + $loop->iteration }}</td> --}}
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $d->name }}</td>
                            <td>{{ $d->description }}</td>
                            <td>
                                @if ($d->is_generated == 'yes')
                                    <i class="text-success fas fa-check" title="{{ __('Aktif') }}"></i>
                                @else
                                    <i class="text-danger fas fa-times" title="{{ __('Tidak aktif') }}"></i>
                                @endif
                            </td>
                            <td>
                                @if ($d->status == 'active')
                                    <i class="text-success fas fa-check" title="{{ __('Aktif') }}"></i>
                                @else
                                    <i class="text-danger fas fa-times" title="{{ __('Tidak aktif') }}"></i>
                                @endif
                            </td>
                            <td>
                                <a href="/admin/tabular/{{ $d->id }}" class="btn btn-primary btn-sm mt-1" title="{{ __('Edit') }}"><i class="fas fa-pen"></i></a>
                                <form action="/admin/tabular/{{ $d->id }}/gentable" method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn bg-olive btn-sm mt-1" title="{{ __('Buat') }}" @if ($d->is_generated == 'yes' || !$d->cnt) disabled @endif><i class="fas fa-cog"></i></button>
                                </form>
                                <form action="/admin/tabular/{{ $d->id }}/deltable" method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn bg-maroon btn-sm mt-1" title="{{ __('Hapus Tabel') }}" onclick="return confirm('{{ __('Apakah Anda yakin akan menghapus tabel?') }}')" @if ($d->is_generated == 'no') disabled @endif><i class="fas fa-times-circle"></i></button>
                                </form>
                                <a href="/admin/dtabular/{{ $d->id }}" class="btn btn-info btn-sm mt-1" title="{{ __('Detail Tabular') }}"><i class="fas fa-list-ol"></i></a>
                                <form action="/admin/tabular/{{ $d->id }}/migrate" class="d-inline">
                                    <button class="btn btn-success btn-sm mt-1" title="{{ __('Unggah') }}" @if ($d->is_generated == 'no' || !$d->cnt) disabled @endif><i class="fas fa-upload"></i></button>
                                </form>
                                <form action="/admin/tabular/{{ $d->id }}" method="POST" class="d-inline">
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
            </div>
            <div class="tab-pane fade @if (app('request')->input('tab') == 'thematic') show active @endif" id="tab-thematic" role="tabpanel" aria-labelledby="tab-thematic-tab">
                <a class="btn btn-primary" href="/admin/thematic/add"><i class="fas fa-plus"></i> {{ __('Tambah') }}</a>
                <hr>
                <table class="table table-hover datatable-v">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>{{ __('Nama Tabular') }}</th>
                            <th>{{ __('Deskripsi') }}</th>
                            <th>{{ __('Sumber Data (Tabular)') }}</th>
                            <th>{{ __('Status') }}</th>
                            <th>{{ __('Aksi') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (count($data2))
                        @foreach ($data2 as $d)
                        <tr>
                            {{-- <td>{{ ($data->currentPage() - 1) * $data->perPage() + $loop->iteration }}</td> --}}
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $d->name }}</td>
                            <td>{{ $d->description }}</td>
                            <td>{{ $d->mastertabular->name }}</td>
                            <td>
                                @if ($d->status == 'active')
                                    <i class="text-success fas fa-check" title="{{ __('Aktif') }}"></i>
                                @else
                                    <i class="text-danger fas fa-times" title="{{ __('Tidak aktif') }}"></i>
                                @endif
                            </td>
                            <td>
                                <a href="/admin/thematic/{{ $d->id }}" class="btn btn-primary btn-sm mt-1" title="{{ __('Edit') }}"><i class="fas fa-pen"></i></a>
                                <a href="/admin/dthematic/{{ $d->id }}" class="btn btn-info btn-sm mt-1" title="{{ __('Detail Grafik') }}"><i class="fas fa-list-ol"></i></a>
                                <form action="/admin/thematic/{{ $d->id }}" method="POST" class="d-inline">
                                    @method('delete')
                                    @csrf
                                    <button class="btn btn-danger btn-sm mt-1" title="{{ __('Hapus Entri') }}" onclick="return confirm('{{ __('Apakah anda yakin akan menghapus data?') }}')"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                        @else
                        <tr><td colspan="6" style="text-align: center">--- {{ __('Tidak ada data') }} ---</tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
{{-- <div class="p-1 d-flex justify-content-end">
    {{ $data->links() }}
</div> --}}
@stop