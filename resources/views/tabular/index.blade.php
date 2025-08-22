@extends('partials.template')

@section('menu_content')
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
                                <a href="/tabular/{{ $d->id }}/detail" class="btn btn-primary btn-sm mt-1" title="{{ __('Tampilkan') }}"><i class="fas fa-table"></i></a>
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
            </div>
            <div class="tab-pane fade @if (app('request')->input('tab') == 'thematic') show active @endif" id="tab-thematic" role="tabpanel" aria-labelledby="tab-thematic-tab">
                <table class="table table-hover">
                    <thead>
                        <th>No</th>
                        <th>{{ __('Nama Tabular') }}</th>
                        <th>{{ __('Deskripsi') }}</th>
                        <th>{{ __('Aksi') }}</th>
                    </thead>
                    <tbody>
                        @if (count($data2))
                        @foreach ($data2 as $d)
                        <tr>
                            <td>{{ ($data2->currentPage() - 1) * $data2->perPage() + $loop->iteration }}</td>
                            <td>{{ $d->name }}</td>
                            <td>{{ $d->description }}</td>
                            <td>
                                <a href="/thematic/{{ $d->id }}/detail" class="btn btn-primary btn-sm mt-1" title="{{ __('Tampilkan') }}"><i class="fas fa-table"></i></a>
                            </td>
                        </tr>   
                        @endforeach
                        @else
                        <tr><td colspan="4" style="text-align: center">--- {{ __('Tidak ada data') }} ---</td></tr>
                        @endif
                    </tbody>
                </table>
                <div class="p-1 d-flex justify-content-end">
                    {{ $data2->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@stop