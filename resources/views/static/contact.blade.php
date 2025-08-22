@extends('partials.template')

@section('menu_content')
<form action="/contact/store" method="POST" class="form-horizontal">
    @csrf
    <div class="row">
        <div class="col-lg-6">
            <div class="card-body">
                <div class="form-group row">
                    <label for="name" class="col-sm-3 col-form-label">{{ __('Nama') }} <span class="text-danger">*</span></label>
                    <div class="col-sm-9">
                        <input type="text" id="name" name="name" class="form-control" autocomplete="off" required>
                        @error('name')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="form-group row">
                    <label for="company_name" class="col-sm-3 col-form-label">{{ __('Nama Perusahaan') }} <span class="text-danger">*</span></label>
                    <div class="col-sm-9">
                        <input type="text" id="company_name" name="company_name" class="form-control" autocomplete="off" required>
                        @error('company_name')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="form-group row">
                    <label for="email" class="col-sm-3 col-form-label">{{ __('Email') }} <span class="text-danger">*</span></label>
                    <div class="col-sm-9">
                        <input type="text" id="email" name="email" class="form-control" autocomplete="off" required>
                        @error('email')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="form-group row">
                    <label for="contact_no" class="col-sm-3 col-form-label">{{ __('No. Telepon') }}</label>
                    <div class="col-sm-9">
                        <input type="text" id="contact_no" name="contact_no" class="form-control" autocomplete="off">
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card-body">
                <div class="form-group row">
                    <label for="email" class="col-sm-3 col-form-label">{{ __('Jenis') }} <span class="text-danger">*</span></label>
                    <div class="col-sm-9">
                        <select id="type" name="type" class="form-control" required>
                            <option value="">{{ __('Pilih data') }}</option>
                            <option value="inforeq">{{ __('Permintaan Informasi') }}</option>
                            <option value="offer">{{ __('Penawaran') }}</option>
                            <option value="complaint">{{ __('Keluhan') }}</option>
                        </select>
                        @error('type')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="form-group row">
                    <label for="title" class="col-sm-3 col-form-label">{{ __('Judul Pesan') }} <span class="text-danger">*</span></label>
                    <div class="col-sm-9">
                        <input type="text" id="title" name="title" class="form-control" autocomplete="off" required>
                        @error('title')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="form-group row">
                    <label for="body" class="col-sm-3 col-form-label">{{ __('Isi Pesan') }} <span class="text-danger">*</span></label>
                    <div class="col-sm-9">
                        <textarea id="body" name="body" rows="4" class="form-control" required style="resize: none"></textarea>
                        @error('body')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-12 text-right">
            <div class="card-body" style="padding-top: 0">
                <button type='submit' class='btn btn-primary' value='Simpan'><i class="fas fa-paper-plane"></i> {{ __('Kirim') }}</button>
            </div>
        </div>
    </div>
</form>
@stop