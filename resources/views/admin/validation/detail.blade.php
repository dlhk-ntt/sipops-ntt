@extends('partials.template_admin')

@section('menu_content')
<h5>{{ $page_title2 }}</h5>
<form action="/admin/validation/{{ $data->id }}" method="POST">
    @csrf
    @method('put')
    @php
    switch ($data->status) {
        case 'new': $status = '<i class="fas fa-sticky-note text-primary" title="'. __('Baru') .'"></i>'; break;
        case 'approved': $status = '<i class="fas fa-check-circle text-success" title="'. __('Disetujui') .'"></i>'; break;
        case 'unapproved': $status = '<i class="fas fa-times-circle text-danger" title="'. __('Tidak Disetujui') .'"></i>'; break;
    }
    @endphp
    <table class="table table-borderless">
        <tr>
            <td class="col-3">{{ __('Kelompok Data') }}</td>
            <td>{{ $data->data_group }}</td>
        </tr>
        <tr>
            <td>{{ __('Jenis') }}</td>
            <td>{{ $data->type }}</td>
        </tr>
        <tr>
            <td>{{ __('Detail Data') }}</td>
            <td>
                <span id="chevron-validation" class="text-primary" onclick="toggleValidationDetail()" title="{{ __('Klik untuk menampilkan/menyembunyikan detail data validasi') }}"><i class="fas fa-chevron-circle-down"></i></span>
                <div id="validation-detail" style="display: none">
                @foreach (json_decode($data->data_detail) as $key=>$value)
                    @if (gettype($value) == 'object')
                        {{ $key }}:<br>
                        @foreach ($value as $k2 => $v2)
                            &nbsp;&nbsp;&nbsp;&nbsp;{{ $k2 }}: {{ $v2 }}<br>
                        @endforeach
                    @else
                        {{ $key }}: {{ $value }}<br>
                    @endif
                @endforeach
                </div>
            </td>
        </tr>
        <tr>
            <td>{{ __('Diinput') }}</td>
            <td>{{ __('Oleh') }}: {{ $data->user_inputt->name }}&nbsp;&nbsp;&nbsp;&nbsp;{{ __('Pada') }}: {{ $data->inputted_at }}</td>
        </tr>
        <tr>
            <td>{{ __('Status') }}</td>
            <td>{!! $status !!}</td>
        </tr>
        <tr>
            <td>{{ __('Divalidasi') }}</td>
            <td>
                @if ($data->validator || $data->validated_at)
                {{ __('Oleh') }}: {{ $data->validatorr->name }}&nbsp;&nbsp;&nbsp;&nbsp;{{ __('Pada') }}: {{ $data->validated_at }}
                @else -
                @endif
            </td>
        </tr>
        <tr>
            <td colspan="2" style="text-align: right">
                <input type="hidden" id="submit_type" name="submit_type">
                <a class='btn btn-primary' href='/admin/validation'><i class="fas fa-arrow-left"></i> {{ __('Kembali') }}</a>
                <button type='submit' class='btn btn-danger' value='TidakSetuju' onclick="setSubmitType('X')" @if ($data->status != 'new') disabled @endif><i class="fas fa-times-circle"></i> {{ __('Tidak Setuju') }}</button>
                <button type='submit' class='btn btn-success' value='Setuju' onclick="setSubmitType('O')" @if ($data->status != 'new') disabled @endif><i class="fas fa-check-circle"></i> {{ __('Setuju') }}</button>
            </td>
        </tr>
    </table>
</form>
@stop

@section('customJS')
function setSubmitType(what) {
    if (what == 'X') $('#submit_type').val('unapproved');
    else $('#submit_type').val('approved');
}
@stop