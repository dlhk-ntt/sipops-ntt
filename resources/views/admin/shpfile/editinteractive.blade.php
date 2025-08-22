@extends('partials.template_admin')

@section('menu_content')
<h5>{{ $page_title2 }}</h5>
<form action="/admin/shpfile-in/{{ $data->id }}" method="POST">
    @csrf
    @method('put')
    <table class="table table-borderless">
        <tr>
            <td>{{ __('Nama Tabel') }}</td>
            <td>{{ $data->table_name }}</td>
        </tr>
        <tr>
            <td>{{ __('Nama File SHP') }}</td>
            <td>{{ $data->shp_filename }}</td>
        </tr>
        <tr>
            <td>{{ __('Kolom Tersedia') }}</td>
            <td>{{ str_replace(',', ', ', $data->available_fields) }}</td>
        </tr>
        <tr>
            <td>{{ __('Kolom Terpilih') }}</td>
            <td class="row">
                @php $fields = explode(',', $data->available_fields) @endphp
                @foreach ($fields as $f)
                    <div class="form-group col-3">
                        <input type="checkbox" id="sel_fields" name="sel_fields[]" value="{{ $f }}" @if (str_contains($data->selected_fields, $f)) checked @endif> {{ $f }}
                    </div>
                @endforeach
            </td>
        </tr>
        <tr>
            <td>{{ __('Regional') }}</td>
            <td>
                <input type="checkbox" id="is_regional" name="is_regional" @if($data->is_regional == "yes") checked @endif> {{ __('Ya') }}
            </td>
        </tr>
        <tr>
            <td>{{ __('Ditampilkan') }}</td>
            <td>
                <input type="checkbox" id="is_shown" name="is_shown" @if($data->is_shown == "yes") checked @endif> {{ __('Ya') }}
            </td>
        </tr>
        <tr>
            <td colspan="2" style="text-align: right">
                <a class='btn btn-primary' href='#' onClick='history.back()'><i class="fas fa-times"></i> {{ __('Batal') }}</a>
                <button type='submit' class='btn btn-primary' value='Simpan'><i class="fas fa-save"></i> {{ __('Simpan') }}</button>
            </td>
        </tr>
    </table>
</form>
@stop