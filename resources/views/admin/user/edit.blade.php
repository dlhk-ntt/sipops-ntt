@extends('partials.template_admin')

@section('menu_content')
<h5>{{ $page_title2 }}</h5>
<form action="/admin/user/{{ $data->id }}" method="POST">
    @csrf
    @method('put')
    <table class="table table-borderless">
        <tr>
            <td>{{ __('Nama Pengguna') }}</td>
            <td>
                {{ $data->username }}
                <input type="hidden" id="username" name="username" value="{{ $data->username }}">
            </td>
        </tr>
        <tr>
            <td>{{ __('Nama Lengkap') }} <span class="text-danger">*</span></td>
            <td>
                <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" autocomplete="off" required value="{{ old('name', $data->name) }}">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </td>
        </tr>
        <tr>
            <td>{{ __('No. Telepon') }} <span class="text-danger">*</span></td>
            <td>
                <input type="text" id="phone_no" name="phone_no" class="form-control @error('phone_no') is-invalid @enderror" autocomplete="off" required value="{{ old('phone_no', $data->phone_no) }}">
                @error('phone_no')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </td>
        </tr>
        <tr>
            <td>{{ __('Email') }} <span class="text-danger">*</span></td>
            <td>
                <input type="text" id="email" name="email" class="form-control @error('email') is-invalid @enderror" autocomplete="off" required value="{{ old('email', $data->email) }}">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </td>
        </tr>
        <tr>
            <td>{{ __('Peran') }} <span class="text-danger">*</span></td>
            <td>
                <select id="role" name="role" class="form-control" required>
                    <option value="">{{ __('Pilih Peran') }}</option>
                    <option value="admin" @if(old('role') == 'admin' || $data->role == 'admin') selected @endif>Admin</option>
                    <option value="editor" @if(old('role') == 'editor' || $data->role == 'editor') selected @endif>Editor</option>
                    {{-- <option value="viewer">Viewer</option> --}}
                </select>
                @error('role')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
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
