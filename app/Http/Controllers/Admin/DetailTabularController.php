<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\DetailTabular;
use App\Models\MasterTabular;
use App\Http\Controllers\Controller;
use App\Models\ReferenceData;
use App\Models\ReferenceTabular;
use Illuminate\Support\Facades\Auth;

class DetailTabularController extends Controller
{
    public function index($mtabular) {
        $data = MasterTabular::find($mtabular);
        $detail = DetailTabular::where('master_id', $mtabular)->orderBy('status', 'asc')->orderBy('order')->paginate(5);
        return view('admin.tabular.indexdetail', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Detail Tabular'),
            'breadcrumb' => trans('Pengaturan'),
            'active' => 'tabular',
            'data' => $data,
            'detail' => $detail,
        ]);
    }

    public function reorder($mtabular) {
        return view('admin.tabular.reorderdetail', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Susun Urutan Detail Tabular'),
            'breadcrumb' => trans('Pengaturan'),
            'active' => 'tabular',
            'data' => MasterTabular::find($mtabular),
            'detail' => DetailTabular::where('master_id', $mtabular)->orderBy('order')->get(),
        ]);
    }

    public function saveorder(Request $request, $mtabular) {
        // dd($request);
        $order = explode(',', $request->hdn_order);
        $i = 1;
        foreach ($order as $o) {
            $data['order'] = $i;
            $data['modified_by'] = Auth::user()->username;
            DetailTabular::find($o)->update($data);
            $i++;
        }
        return redirect('/admin/dtabular/' . $mtabular)->with('successMsg', trans('Berhasil mengubah urutan detail tabular'));
    }

    public function getdetaillist($id) {
        $detaillist = DetailTabular::where('master_id', $id)->where('status', 'active')->orderBy('order')->select(['id','name'])->get();
        return response()->json($detaillist);
    }

    public function getdatatype($id) {
        $detail = DetailTabular::find($id)->datatype;
        return response()->json($detail);
    }

    public function add($mtabular) {
        return view('admin.tabular.adddetail', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Tambah Detail Tabular'),
            'breadcrumb' => trans('Pengaturan'),
            'data' => MasterTabular::find($mtabular),
            'lstreference' => ReferenceData::get(),
            'active' => 'tabular'
        ]);
    }

    public function store(Request $request, $mtabular) {
        $rules = [
            'name' => 'required',
            'datatype' => 'required',
        ];
        $validatedData = $request->validate($rules);
        $validatedData['master_id'] = $mtabular;
        $validatedData['datatype'] = $request->datatype;
        $validatedData['status'] = 'active';
        $validatedData['keyfield'] = ($request->keyfield ? 'yes' : 'no');
        $validatedData['created_by'] = Auth::user()->username;
        $validatedData['modified_by'] = Auth::user()->username;
        $detail_id = DetailTabular::create($validatedData)->id;
        if ($request->datatype == 'reference') {
            $datatype['detail_id'] = $detail_id;
            $datatype['reference_table'] = $request->referto;
            $datatype['created_by'] = Auth::user()->username;
            $datatype['modified_by'] = Auth::user()->username;
            ReferenceTabular::create($datatype);
        }
        return redirect('/admin/dtabular/' . $mtabular)->with('successMsg', trans('Berhasil menambahkan detail tabular'));
    }

    public function edit($mtabular, $id) {
        $detail = DetailTabular::find($id);
        if ($detail->datatype == 'reference')
            $reference = ReferenceTabular::where('detail_id', $id)->first();
        else $reference = '';
        return view('admin.tabular.editdetail', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Edit Master Tabular'),
            'breadcrumb' => trans('Pengaturan'),
            'data' => MasterTabular::find($mtabular),
            'detail' => $detail,
            'lstreference' => ReferenceData::get(),
            'reference' => $reference,
            'active' => 'tabular'
        ]);
    }

    public function update(Request $request, $mtabular, $id) {
        // dd($request);
        $rules = [
            'name' => 'required',
            'datatype' => 'required',
        ];
        $validatedData = $request->validate($rules);
        $validatedData['datatype'] = $request->datatype;
        $validatedData['keyfield'] = ($request->keyfield ? 'yes' : 'no');
        $validatedData['status'] = ($request->status ? "active" : "inactive");
        $validatedData['modified_by'] = Auth::user()->username;
        DetailTabular::find($id)->update($validatedData);
        if ($request->old_datatype == 'reference') {
            ReferenceTabular::where('detail_id',$id)->delete();
        }
        if ($request->datatype == 'reference') {
            $datatype['detail_id'] = $id;
            $datatype['reference_table'] = $request->referto;
            $datatype['created_by'] = Auth::user()->username;
            $datatype['modified_by'] = Auth::user()->username;
            ReferenceTabular::create($datatype);
        }
        return redirect('/admin/dtabular/' . $mtabular)->with('successMsg', trans('Berhasil mengubah detail tabular'));
    }

    public function destroy($mtabular, $id) {
        DetailTabular::destroy($id);
        return redirect('/admin/dtabular/' . $mtabular)->with('successMsg', trans('Berhasil menghapus detail tabular'));
    }
}
