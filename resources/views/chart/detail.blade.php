@extends('partials.template')

@section('menu_content')
<h5>{{ $data[2] }}</h5>
@if (strlen($data[3])) <p>{{ $data[3] }}</p> @endif
<a class="btn btn-secondary" href="/chart" title="{{ __('Kembali') }}"><i class="fas fa-arrow-left"></i></a>
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <div class="chart" style="min-height: 400px" class="col-8">
                    <canvas id="chart-canvas" class="chart-canvas"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <table class="table table-hover table-chart" id="datatable-chart">
            <thead>
                <tr>
                    <th>No</th>
                    @foreach ($data[5] as $h)
                        <th>{{ $h }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach ($data[7] as $r)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    @foreach ($data[6] as $h)
                        <td>{{ (is_null($r->$h) ? 0 : $r->$h) }}</td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@stop

@section('customJS')
data_chart = {!! json_encode($data) !!};
genChart('', data_chart, 'chart-canvas');
@stop