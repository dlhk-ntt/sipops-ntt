@extends('partials.template')

@section('menu_content')
@php $fields = []; @endphp
{{-- @dd($data) --}}
<h5>{{ $master->name }}</h5>
<p>{{ $master->description }}</p>
<form action="/tabular/manage/{{ $master->id }}/update/{{ $data->id }}"
 method="POST">
    @csrf
    @method('put')
    <table class="table table-borderless">
        @foreach ($detail as $dt)
        @php
            $field_name = strtolower(str_replace(str_split('\\/:*?"<>|(){}-'), '', str_replace(' ', '_', $dt->name)));
            $required = ($dt->keyfield == 'yes' ? 'required' : '');
            array_push($fields, $field_name . ":" . $dt->datatype);
        @endphp
        <tr>
            <td>{{ $dt->name }} {!! ($dt->keyfield == 'yes' ? '<i class="fas fa-key text-primary" title="'.__('Kolom Kunci').'"></i>' : '') !!}</td>
            <td>
                @switch($dt->datatype)
                    @case('string')
                        <input type="text" id="inp_{{ $field_name }}" name="inp_{{ $field_name }}" class="form-control" autocomplete="off" {{ $required }} value="{{ $data->$field_name }}">
                        @break
                    @case('integer')
                        <input type="number" id="inp_{{ $field_name }}" name="inp_{{ $field_name }}" class="form-control" autocomplete="off" {{ $required }} value="{{ $data->$field_name }}">
                        @break
                    @case('float')
                        <input type="number" id="inp_{{ $field_name }}" name="inp_{{ $field_name }}" step="0.01" class="form-control" autocomplete="off" {{ $required }} value="{{ $data->$field_name }}">
                        @break
                    @case('date')
                        <div class="input-group date" id="reservationdate" data-target-input="nearest">
                            <input id="inp_{{ $field_name }}" name="inp_{{ $field_name }}" type="text" class="form-control datetimepicker-input" autocomplete="off" data-target="#reservationdate"  {{ $required }} value="{{ $data->$field_name }}"/>
                            <div class="input-group-append" data-target="#reservationdate" data-toggle="datetimepicker">
                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                            </div>
                        </div>
                        @break
                    @case('boolean')
                        <input type="checkbox" id="inp_{{ $field_name }}" name="inp_{{ $field_name }}" {{ $required }} @if ($data->$field_name == true) checked @endif> {{ __('Ya') }}
                        @break
                    @case('reference')
                        @php $ref = json_decode($arr_reference[$dt->id]); @endphp
                        <select id="inp_{{ $field_name }}" name="inp_{{ $field_name }}" class="form-control select2" style="width: 100%" {{ $required }}>
                            <option value="">{{ __('Pilih data') }}</option>
                            @foreach ($ref as $r)
                            <option value="{{ $r->id }}" @if ($data->$field_name == $r->id) selected @endif>{{ $r->name }}</option>
                            @endforeach
                        </select>
                        @break
                @endswitch
            </td>
        </tr>
        @endforeach
        <tr>
            <td colspan="2" style="text-align: right">
                <input type="hidden" id="hdn_fields" name="hdn_fields" value="@php echo implode(",", $fields) @endphp">
                <a class='btn btn-primary' href='#' onClick='history.back()'><i class="fas fa-times"></i> {{ __('Batal') }}</a>
                <button type='submit' class='btn btn-primary' value='Simpan'><i class="fas fa-save"></i> {{ __('Simpan') }}</button>
            </td>
        </tr>
    </table>
</form>
@stop