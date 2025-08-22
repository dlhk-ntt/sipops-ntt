@extends('partials.template_admin')

@section('menu_content')
<h5>{{ $page_title2 }}</h5>
<p>{{ __('Nama Master Tabular') }}: <strong>{{ $data->name }}</strong></p>
<form action="/admin/dtabular/{{ $data->id }}/store" method="POST">
    @csrf
    <table class="table table-borderless">
        <tr>
            <td>{{ __('Nama Detail Tabular') }} <span class="text-danger">*</span></td>
            <td>
                <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" autocomplete="off" required value="{{ old('name') }}">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </td>
        </tr>
        <tr>
            <td>{{ __('Tipe Data') }} <span class="text-danger">*</span></td>
            <td>
                <table class="table table-borderless">
                    <tr>
                        <td><input type="radio" id="datatype" name="datatype" value="string" onclick="toggleDataReference()" required> String</td>
                        <td><input type="radio" id="datatype" name="datatype" value="integer" onclick="toggleDataReference()" required> Integer</td>
                        <td><input type="radio" id="datatype" name="datatype" value="float" onclick="toggleDataReference()" required> Float</td>
                    </tr>
                    <tr>
                        <td><input type="radio" id="datatype" name="datatype" value="date" onclick="toggleDataReference()" required> Date</td>
                        <td><input type="radio" id="datatype" name="datatype" value="boolean" onclick="toggleDataReference()" required> Boolean</td>
                        <td>
                            <input type="radio" id="datatype" name="datatype" value="reference" onclick="toggleDataReference()" required> Reference: 
                            <select id="referto" name="referto" class="form-control d-inline" style="width:160px" required disabled>
                                <option value="">{{ __('Pilih reference') }}</option>
                                @foreach ($lstreference as $r)
                                    <option value="{{ $r->table_name }}">{{ $r->name }}</option>
                                @endforeach
                            </select>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td>{{ __('Kolom Kunci') }}</td>
            <td>
                <input type="checkbox" id="keyfield" name="keyfield"> {{ __('Ya') }}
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

@section('customJS')
function toggleDataReference() {
    if ($("#datatype:checked").val() == "reference")
        $("#referto").prop('disabled','');
    else $("#referto").prop('disabled','disabled');
}
@stop