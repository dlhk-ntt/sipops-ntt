@extends('partials.template')

@section('menu_content')
<form action="/commodity/manage/{{ $data->id }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('put')
    <div class="row p-1">
        <div class="col-lg-4 p-2">
            <div class="border d-flex align-items-center justify-content-center h-100" style=" text-align: center">
                <div>
                    {{ __('Foto Komoditas') }} <button type="button" id="btn_delphoto" class="btn btn-danger btn-sm" onclick="clearFile('image', 'photo')" title="{{ __('Hapus gambar') }}" @if (!$data->photo) disabled @endif><i class="fas fa-trash"></i></button>
                    <a id="a-photo" href="{{ $data->photo ? asset('img/commodity') . "/" . $data->photo : asset('img') . "/NO_IMAGE.png" }}" target="_blank"><img id="img-photo" class="img-fluid img-dtl-commodity mx-auto d-block my-1" src="{{ $data->photo ? asset('img/commodity') . "/" . $data->photo : asset('img') . "/NO_IMAGE.png" }}"></a>
                    <input type="hidden" id="hdn_photo" name="hdn_photo" value="{{ $data->photo }}">
                    <input type="hidden" id="cur_photo" name="cur_photo" value="{{ $data->photo }}">
                    <input type="file" id="photo" name="photo" accept="image/png, image/jpeg">
                </div>
            </div>
        </div>
        <div class="col-lg-8 p-2">
            <table class="table table-borderless">
                <tr>
                    <td>{{ __('Nama Komoditas') }} <span class="text-danger">*</span></td>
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
                    <td>{{ __('Jenis') }} <span class="text-danger">*</span></td>
                    <td>
                        <input type="radio" id="type" name="type" value="hhk" required @if ($data->type == 'hhk') checked @endif> {{ __('Hasil Hutan Kayu') }}<br>
                        <input type="radio" id="type" name="type" value="hhbk" required @if ($data->type == 'hhbk') checked @endif> {{ __('Hasil Hutan Bukan Kayu') }}
                    </td>
                </tr>
                <tr>
                    <td>{{ __('Nama Kelompok') }} <span class="text-danger">*</span></td>
                    <td>
                        <input type="text" id="group_name" name="group_name" class="form-control @error('group_name') is-invalid @enderror" autocomplete="off" required value="{{ old('group_name', $data->group_name) }}">
                        @error('group_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </td>
                </tr>
                <tr>
                    <td>{{ __('Surat Keputusan PS') }}</td>
                    <td>
                        <input type="text" id="sk_ps" name="sk_ps" class="form-control @error('sk_ps') is-invalid @enderror" autocomplete="off" value="{{ old('sk_ps', $data->sk_ps) }}">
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
            <input type="number" id="production_amount" name="production_amount" min="0" class="form-control d-inline" style="width: 100px" onkeyup="removeNonNumeric(this); updateEcoVal();" value="{{ $data->production_amount }}" autocomplete="off">
            <select id="smallest_unit" name="smallest_unit" class="form-control d-inline" style="width: 120px">
                <option>{{ __('Pilih data') }}</option>
                @foreach ($unit as $u)
                    <option value="{{ $u->code }}" @if ($u->code == $data->smallest_unit) selected @endif>{{ $u->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-lg-4 p-2">
            {{ __('Harga Satuan') }}&nbsp;&nbsp;
            <input type="number" id="unit_price" name="unit_price" min="0" class="form-control d-inline" style="width: 200px" onkeyup="removeNonNumeric(this); updateEcoVal();" value="{{ $data->unit_price }}" autocomplete="off">
        </div>
        <div class="col-md-3 p-2">{{ __('Nilai Ekonomi') }}:&nbsp;&nbsp;<span id="span_ecovalue">{{ number_format($data->economic_value, 0, ',', '.') }}</span><input type="hidden" id="economic_value" name="economic_value" value="{{ $data->economic_value }}"></div>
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
            <input type="text" id="kecamatan" name="kecamatan" class="form-control" required value="{{ $data->kecamatan }}" autocomplete="off">
        </div>
        <div class="col-lg-3 p-2">
            {{ __('Kelurahan') }} <span class="text-danger">*</span>
            <input type="text" id="kelurahan" name="kelurahan" class="form-control" required value="{{ $data->kelurahan }}" autocomplete="off">
        </div>
        <div class="col-lg-12 p-2">
            {{ __('Alamat') }}
            <input type="text" id="address" name="address" class="form-control" value="{{ $data->address }}" autocomplete="off">
        </div>
    </div>
    <div class="border row mt-3 p-1">
        <div class="col-lg-4 p-2">
            {{ __('Nama Narahubung') }} <span class="text-danger">*</span>
            <input type="text" id="contact_person" name="contact_person" class="form-control" required value="{{ $data->contact_person }}" autocomplete="off">
        </div>
        <div class="col-lg-4 p-2">
            {{ __('Email') }}
            <input type="text" id="contact_person_email" name="contact_person_email" class="form-control" value="{{ $data->contact_person_email }}" autocomplete="off">
        </div>
        <div class="col-lg-4 p-2">
            {{ __('No. Telepon') }} <span class="text-danger">*</span>
            <input type="text" id="contact_person_phone" name="contact_person_phone" class="form-control" required value="{{ $data->contact_person_phone }}" autocomplete="off">
            <div>
                <input type="checkbox" id="is_phone_wa" name="is_phone_wa" @if ($data->is_phone_wa) checked @endif>&nbsp;{{ __('Nomor ini terhubung dengan WhatsApp') }}
            </div>
        </div>
    </div>
    <div class="mt-3 p-1" style="text-align: right">
        <a class="btn btn-primary" href="#" onclick="history.back()"><i class="fas fa-times"></i> {{ __('Batal') }}</a>
        <button type="submit" class="btn btn-primary" value="Simpan"><i class="fas fa-save"></i> {{ __('Simpan') }}</button>
    </div>
</form>
@stop

@section('customJS')
setItemList('provinsi', {{ $data->provinsi_id }})
setItemList('kabkota', {{ $data->kabkota_id }})
@stop