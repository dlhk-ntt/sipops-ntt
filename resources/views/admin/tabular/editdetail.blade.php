@extends('partials.template_admin')

@section('menu_content')
<h5>{{ $page_title2 }}</h5>
<p>{{ __('Nama Master Tabular') }}: <strong>{{ $data->name }}</strong></p>
<form action="/admin/dtabular/{{ $data->id }}/{{ $detail->id }}" method="POST">
    @csrf
    @method('put')
    <table class="table table-borderless">
        <tr>
            <td>{{ __('Nama Detail Tabular') }} <span class="text-danger">*</span></td>
            <td>
                <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" autocomplete="off" required value="{{ old('name', $detail->name) }}">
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
                        <td><input type="radio" id="datatype" name="datatype" value="string" onclick="toggleDataReference()" required @if($detail->datatype == 'string') checked @endif> String</td>
                        <td><input type="radio" id="datatype" name="datatype" value="integer" onclick="toggleDataReference()" required @if($detail->datatype == 'integer') checked @endif> Integer</td>
                        <td><input type="radio" id="datatype" name="datatype" value="float" onclick="toggleDataReference()" required @if($detail->datatype == 'float') checked @endif> Float</td>
                    </tr>
                    <tr>
                        <td><input type="radio" id="datatype" name="datatype" value="date" onclick="toggleDataReference()" required @if($detail->datatype == 'date') checked @endif> Date</td>
                        <td><input type="radio" id="datatype" name="datatype" value="boolean" onclick="toggleDataReference()" required @if($detail->datatype == 'boolean') checked @endif> Boolean</td>
                        <td>
                            <input type="radio" id="datatype" name="datatype" value="reference" onclick="toggleDataReference()" required @if($detail->datatype == 'reference') checked @endif> Reference: 
                            <select id="referto" name="referto" class="form-control d-inline" style="width:160px" required  @if($detail->datatype != 'reference') disabled @endif>
                                <option value="">{{ __('Pilih reference') }}</option>
                                @foreach ($lstreference as $r)
                                    <option value="{{ $r->table_name }}" @if ($detail->datatype == 'reference' && $reference->reference_table == $r->table_name) selected @endif>{{ $r->name }}</option>                                    
                                @endforeach
                            </select>
                        </td>
                    </tr>
                </table>
                <input type="hidden" id="old_datatype" name="old_datatype" value="{{ $detail->datatype }}">
            </td>
        </tr>
        <tr>
            <td>{{ __('Kolom Kunci') }}</td>
            <td>
                <input type="checkbox" id="keyfield" name="keyfield" @if($detail->keyfield == "yes") checked @endif> {{ __('Ya') }}
            </td>
        </tr>
        <tr>
            <td>{{ __('Status') }}</td>
            <td>
                <input type="checkbox" id="status" name="status" @if($detail->status == "active") checked @endif> {{ __('Aktif') }}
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