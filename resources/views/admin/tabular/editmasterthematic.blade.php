@extends('partials.template_admin')

@section('menu_content')
<h5>{{ $page_title2 }}</h5>
<form action="/admin/thematic/{{ $data->id }}" method="POST">
    @csrf
    @method('put')
    <table class="table table-borderless">
        <tr>
            <td>{{ __('Nama Master Tabular Tematik') }} <span class="text-danger">*</span></td>
            <td>
                <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" autocomplete="off" required value="{{ old('name', $data->name) }}">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </td>
        </tr>
        <tr>
            <td>{{ __('Deskripsi') }}</td>
            <td>
                <input type="text" id="description" name="description" class="form-control @error('description') is-invalid @enderror" autocomplete="off" value="{{ old('description', $data->description) }}">
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </td>
        </tr>
        <tr>
            <td>{{ __('Sumber Data (Tabular)') }}</td>
            <td>
                <select id="master_tabular_id" name="master_tabular_id" class="form-control" required>
                    <option value="">{{ __('Pilih Sumber Data') }}</option>
                    @foreach ($tabular as $t)
                        <option value="{{ $t->id }}" @if ($data->master_tabular_id == $t->id) selected @endif>{{ $t->name }}</option>
                    @endforeach
                </select>
            </td>
        </tr>
        <tr>
            <td>{{ __('Status') }}</td>
            <td>
                <input type="checkbox" id="status" name="status" @if($data->status == "active") checked @endif> {{ __('Aktif') }}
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