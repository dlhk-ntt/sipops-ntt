<?php

namespace App\Http\Controllers;

use App\Models\ItemUnit;
use App\Models\Commodity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommodityController extends Controller
{
    public function index_hhk() {
        $data = Commodity::where('type', 'hhk')->where('status', 'published')->paginate(8);
        return view('commodity.index', [
            'page_title' => trans('Hasil Hutan Kayu'),
            'breadcrumb' => trans('Komoditas').'|'.trans('Hasil Hutan Kayu'),
            'data' => $data,
            'urlmanage' => '/commodity/manage',
            'ismanagedbyeditor' => true,
        ]);
    }

    public function index_hhbk() {
        $data = Commodity::where('type', 'hhbk')->where('status', 'published')->paginate(8);
        return view('commodity.index', [
            'page_title' => trans('Hasil Hutan Bukan Kayu'),
            'breadcrumb' => trans('Komoditas').'|'.trans('Hasil Hutan Bukan Kayu'),
            'data' => $data,
            'urlmanage' => '/commodity/manage',
            'ismanagedbyeditor' => true,
        ]);
    }

    public function detail($id) {
        $data = Commodity::leftJoin('item_units', 'commodities.smallest_unit', 'item_units.code')->where('commodities.id', $id)->select('commodities.*','item_units.name as unit_name')->first();
        switch($data->type) {
            case 'hhk': $type = trans('Hasil Hutan Kayu'); break;
            case 'hhbk': $type = trans('Hasil Hutan Bukan Kayu'); break;
        }
        return view('commodity.detail', [
            'page_title' => trans('Detail Komoditas') . ' ' . $type,
            'breadcrumb' => trans('Komoditas').'|'.trans('Detail Komoditas').' '.$type,
            'data' => $data,
        ]);
    }

    public function manage() {
        $data = Commodity::paginate(10);
        return view('commodity.manage', [
            'page_title' => trans('Kelola Komoditas'),
            'breadcrumb' => trans('Komoditas').'|'.trans('Kelola Komoditas'),
            'data' => $data
        ]);
    }

    public function add() {
        return view('commodity.add', [
            'page_title' => trans('Tambah Komoditas'),
            'breadcrumb' => trans('Komoditas').'|'.trans('Kelola Komoditas').'|'.trans('Tambah Komoditas'),
            'unit' => ItemUnit::get(),
        ]);
    }

    public function store(Request $request) {
        $datval = new DataValidationController();
        $rules = [
            'name' => 'required',
            'type' => 'required',
            'group_name' => 'required',
            'provinsi' => 'required',
            'kabkota' => 'required',
            'contact_person' => 'required',
            'contact_person_phone' => 'required',
        ];
        $destinationPath = 'img/commodity';
        $validatedData = $request->validate($rules);
        $validatedData['description'] = (strlen($request->description) ? $request->description : '-');
        $validatedData['sk_ps'] = (strlen($request->sk_ps) ? $request->sk_ps : '-');
        $validatedData['kps_group_id'] = 0;
        $validatedData['production_amount'] = (strlen($request->production_amount) ? $request->production_amount : 0);
        $validatedData['smallest_unit'] = (strlen($request->smallest_unit) ? $request->smallest_unit : '-');
        $validatedData['unit_price'] = (strlen($request->unit_price) ? $request->unit_price : 0);
        $validatedData['economic_value'] = (strlen($request->economic_value) ? $request->economic_value : 0);
        $validatedData['provinsi_id'] = $request->provinsi;
        $validatedData['kabkota_id'] = $request->kabkota;
        $validatedData['kecamatan'] = $request->kecamatan;
        $validatedData['kelurahan'] = $request->kelurahan;
        $validatedData['address'] = (strlen($request->address) ? $request->address : '-');
        $validatedData['contact_person_email'] = (strlen($request->contact_person_email) ? $request->contact_person_email : '-');
        $validatedData['is_phone_wa'] = ($request->is_phone_wa ? 'true' : 'false');
        $validatedData['user_id'] = Auth::user()->id;
        $validatedData['created_by'] = Auth::user()->username;
        $validatedData['modified_by'] = Auth::user()->username;
        $file = $request->file('photo');
        if ($file) {
            $file->move($destinationPath, $file->getClientOriginalName());
            $validatedData['photo'] = $file->getClientOriginalName();
        } else $validatedData['photo'] = '';
        if (Auth::user()->role == 'editor') {
            $validatedData['status'] = 'new';
            $validatedData['published_at'] = null;
            $msg = trans('Data sudah berhasil ditambahkan, menunggu validasi dari admin');
        } else {
            $validatedData['status'] = 'published';
            $validatedData['published_at'] = now();
            $msg = trans('Berhasil menambahkan komoditas');
        }
        // [!!!] create DataValidation item
        $id_commodity = Commodity::create($validatedData)->id;
        if (Auth::user()->role == 'editor') {
            $param = array('id' => strval($id_commodity), 'type' => 'insert', 'detail' => $validatedData);
            $datval->genDataValidation('komoditas', 'insert', json_encode($param));
        }
        return redirect('/commodity/manage')->with('successMsg', $msg);
    }

    public function edit($id) {
        return view('commodity.edit', [
            'page_title' => trans('Edit Komoditas'),
            'breadcrumb' => trans('Komoditas').'|'.trans('Kelola Komoditas').'|'.trans('Edit Komoditas'),
            'unit' => ItemUnit::get(),
            'data' => Commodity::find($id),
        ]);
    }

    public function update(Request $request, $id) {
        $datval = new DataValidationController();
        $rules = [
            'name' => 'required',
            'type' => 'required',
            'group_name' => 'required',
            'provinsi' => 'required',
            'kabkota' => 'required',
            'contact_person' => 'required',
            'contact_person_phone' => 'required',
        ];
        $destinationPath = 'img/commodity';
        $validatedData = $request->validate($rules);
        $validatedData['description'] = (strlen($request->description) ? $request->description : '-');
        $validatedData['sk_ps'] = (strlen($request->sk_ps) ? $request->sk_ps : '-');
        $validatedData['kps_group_id'] = 0;
        $validatedData['production_amount'] = (strlen($request->production_amount) ? $request->production_amount : 0);
        $validatedData['smallest_unit'] = (strlen($request->smallest_unit) ? $request->smallest_unit : '-');
        $validatedData['unit_price'] = (strlen($request->unit_price) ? $request->unit_price : 0);
        $validatedData['economic_value'] = (strlen($request->economic_value) ? $request->economic_value : 0);
        $validatedData['provinsi_id'] = $request->provinsi;
        $validatedData['kabkota_id'] = $request->kabkota;
        $validatedData['kecamatan'] = $request->kecamatan;
        $validatedData['kelurahan'] = $request->kelurahan;
        $validatedData['address'] = (strlen($request->address) ? $request->address : '-');
        $validatedData['contact_person_email'] = (strlen($request->contact_person_email) ? $request->contact_person_email : '-');
        $validatedData['is_phone_wa'] = ($request->is_phone_wa ? 'true' : 'false');
        $validatedData['modified_by'] = Auth::user()->username;
        $file = $request->file('photo');
        if ($file) {
            $file->move($destinationPath, $file->getClientOriginalName());
            $validatedData['photo'] = $file->getClientOriginalName();
        } else if ($request->cur_photo == '')
            $validatedData['photo'] = '';
        else $validatedData['photo'] = $request->cur_photo;
        if (Auth::user()->role == 'editor') {
            $param = array('id' => $id, 'type' => 'update', 'detail' => $validatedData);
            $datval->genDataValidation('komoditas', 'update', json_encode($param));
            $msg = trans('Menunggu validasi dari admin untuk perubahan data');
        } else {
            Commodity::find($id)->update($validatedData);
            $msg = trans('Berhasil mengubah komoditas');
        }
        return redirect('/commodity/manage')->with('successMsg', $msg);
    }

    public function destroy($id) {
        $datval = new DataValidationController();
        $data = Commodity::find($id);
        if (Auth::user()->role == 'editor') {
            $param = array('id' => $id, 'type' => 'delete', 'detail' => array('type' => $data->type));
            $datval->genDataValidation('komoditas', 'delete', json_encode($param));
            $msg = trans('Menunggu validasi dari admin untuk penghapusan data');
        } else {
            Commodity::destroy($id);
            $msg = trans('Berhasil menghapus komoditas');
        }
        return redirect('/commodity/manage')->with('successMsg', $msg);
    }
}
