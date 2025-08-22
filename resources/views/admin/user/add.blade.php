@extends('partials.template_admin')

@section('menu_content')
<h5>{{ $page_title2 }}</h5>
<form action="/admin/user/store" method="POST">
    @csrf
    <table class="table table-borderless">
        <tr>
            <td>{{ __('Nama Pengguna') }} <span class="text-danger">*</span></td>
            <td>
                <input type="text" id="username" name="username" class="form-control @error('username') is-invalid @enderror" autocomplete="off" required value="{{ old('username') }}">
                @error('username')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </td>
        </tr>
        <tr>
            <td>{{ __('Nama Lengkap') }} <span class="text-danger">*</span></td>
            <td>
                <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" autocomplete="off" required value="{{ old('name') }}">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </td>
        </tr>
        <tr>
            <td>{{ __('No. Telepon') }} <span class="text-danger">*</span></td>
            <td>
                <input type="text" id="phone_no" name="phone_no" class="form-control @error('phone_no') is-invalid @enderror" autocomplete="off" required value="{{ old('phone_no') }}">
                @error('phone_no')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </td>
        </tr>
        <tr>
            <td>{{ __('Email') }} <span class="text-danger">*</span></td>
            <td>
                <input type="text" id="email" name="email" class="form-control @error('email') is-invalid @enderror" autocomplete="off" required value="{{ old('email') }}">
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
                    <option value="admin">Admin</option>
                    <option value="editor">Editor</option>
                    {{-- <option value="viewer">Viewer</option> --}}
                </select>
                @error('role')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </td>
        </tr>
        <tr>
            <td>{{ __('Password') }} <span class="text-danger">*</span></td>
            <td>
                <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" autocomplete="off" required>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </td>
        </tr>
        <tr>
            <td>{{ __('Ketik Ulang Password') }} <span class="text-danger">*</span></td>
            <td>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control @error('password_confirmation') is-invalid @enderror" autocomplete="off" required>
                @error('password_confirmation')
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