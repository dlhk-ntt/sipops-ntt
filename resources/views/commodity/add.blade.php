@extends('partials.template')

@section('menu_content')
<form action="/commodity/manage/store" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="row p-1">
        <div class="col-lg-4 p-2">
            <div class="border d-flex align-items-center justify-content-center h-100" style=" text-align: center">
                <div>
                    {{ __('Foto Komoditas') }}<br><br>
                    <input type="file" id="photo" name="photo" accept="image/png, image/jpeg">
                </div>
            </div>
        </div>
        <div class="col-lg-8 p-2">
            <table class="table table-borderless">
                <tr>
                    <td>{{ __('Nama Komoditas') }} <span class="text-danger">*</span></td>
                    <td>
                        <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" autocomplete="off" required value="{{ old('name') }}">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </td>        
                </tr>
                <tr>
                    <td>{{ __('Deskripsi') }}</td>
                    <td>
                        <input type="text" id="description" name="description" class="form-control @error('description') is-invalid @enderror" autocomplete="off" value="{{ old('description') }}">
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </td>
                </tr>
                <tr>
                    <td>{{ __('Jenis') }} <span class="text-danger">*</span></td>
                    <td>
                        <input type="radio" id="type" name="type" value="hhk" required> {{ __('Hasil Hutan Kayu') }}<br>
                        <input type="radio" id="type" name="type" value="hhbk" required> {{ __('Hasil Hutan Bukan Kayu') }}
                    </td>
                </tr>
                <tr>
                    <td>{{ __('Nama Kelompok') }} <span class="text-danger">*</span></td>
                    <td>
                        <input type="text" id="group_name" name="group_name" class="form-control @error('group_name') is-invalid @enderror" autocomplete="off" required value="{{ old('group_name') }}">
                        @error('group_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </td>
                </tr>
                <tr>
                    <td>{{ __('Surat Keputusan PS') }}</td>
                    <td>
                        <input type="text" id="sk_ps" name="sk_ps" class="form-control @error('sk_ps') is-invalid @enderror" autocomplete="off" value="{{ old('sk_ps') }}">
                        @error('sk_ps')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </td>
                </tr>
            </table>
        </div>
    </div>
    <div class="border row mt-3 p-1">
        <div class="col-lg-5 p-2">
            {{ __('Jumlah Produksi') }}&nbsp;&nbsp;
            <input type="number" id="production_amount" name="production_amount" min="0" class="form-control d-inline" style="width: 100px" onkeyup="removeNonNumeric(this); updateEcoVal();" autocomplete="off">
            <select id="smallest_unit" name="smallest_unit" class="form-control d-inline" style="width: 120px">
                <option>{{ __('Pilih data') }}</option>
                @foreach ($unit as $u)
                    <option value="{{ $u->code }}">{{ $u->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-lg-4 p-2">
            {{ __('Harga Satuan') }}&nbsp;&nbsp;
            <input type="number" id="unit_price" name="unit_price" min="0" class="form-control d-inline" style="width: 200px" onkeyup="removeNonNumeric(this); updateEcoVal();" autocomplete="off">
        </div>
        <div class="col-md-3 p-2">{{ __('Nilai Ekonomi') }}:&nbsp;&nbsp;<span id="span_ecovalue">-</span><input type="hidden" id="economic_value" name="economic_value"></div>
    </div>
    <div class="border row mt-3 p-1">
        <div class="col-lg-3 p-2">
            {{ __('Provinsi') }} <span class="text-danger">*</span>
            <input type="text" id="provinsi-name" name="provinsi-name" class="form-control" onkeyup="getItemList('provinsi', 'provinsi-name')" required autocomplete="off">
            <input type="hidden" id="provinsi" name="provinsi">
        </div>
        <div class="col-lg-3 p-2">
            {{ __('Kabupaten/Kota') }} <span class="text-danger">*</span>
            <input type="text" id="kabkota-name" name="kabkota-name" class="form-control" onkeyup="getItemList('kabkota', 'kabkota-name')" required autocomplete="off">
            <input type="hidden" id="kabkota" name="kabkota">
        </div>
        <div class="col-lg-3 p-2">
            {{ __('Kecamatan') }} <span class="text-danger">*</span>
            <input type="text" id="kecamatan" name="kecamatan" class="form-control" required autocomplete="off">
        </div>
        <div class="col-lg-3 p-2">
            {{ __('Kelurahan') }} <span class="text-danger">*</span>
            <input type="text" id="kelurahan" name="kelurahan" class="form-control" required autocomplete="off">
        </div>
        <div class="col-lg-12 p-2">
            {{ __('Alamat') }}
            <input type="text" id="address" name="address" class="form-control" autocomplete="off">
        </div>
    </div>
    <div class="border row mt-3 p-1">
        <div class="col-lg-4 p-2">
            {{ __('Nama Narahubung') }} <span class="text-danger">*</span>
            <input type="text" id="contact_person" name="contact_person" class="form-control" required autocomplete="off">
        </div>
        <div class="col-lg-4 p-2">
            {{ __('Email') }}
            <input type="text" id="contact_person_email" name="contact_person_email" class="form-control" autocomplete="off">
        </div>
        <div class="col-lg-4 p-2">
            {{ __('No. Telepon') }} <span class="text-danger">*</span>
            <input type="text" id="contact_person_phone" name="contact_person_phone" class="form-control" required autocomplete="off">
            <div>
                <input type="checkbox" id="is_phone_wa" name="is_phone_wa">&nbsp;{{ __('Nomor ini terhubung dengan WhatsApp') }}
            </div>
        </div>
    </div>
    <div class="mt-3 p-1" style="text-align: right">
        <a class="btn btn-primary" href="#" onclick="history.back()"><i class="fas fa-times"></i> {{ __('Batal') }}</a>
        <button type="submit" class="btn btn-primary" value="Simpan"><i class="fas fa-save"></i> {{ __('Simpan') }}</button>
    </div>
</form>
@stop