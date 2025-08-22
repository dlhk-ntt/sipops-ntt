<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DetailTabular;
use Illuminate\Support\Facades\Auth;
use App\Models\DetailThematicTabular;
use App\Models\MasterThematicTabular;

class DetailThematicTabularController extends Controller
{
    public function index($mtabular) {
        $master = MasterThematicTabular::find($mtabular);
        $detail = DetailThematicTabular::where('master_id', $mtabular)->orderBy('id')->paginate(5);
        return view('admin.tabular.indexdetailthematic', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Detail Tabular Tematik'),
            'breadcrumb' => trans('Pengaturan'),
            'active' => 'tabular',
            'master' => $master,
            'detail' => $detail,
        ]);
    }

    public function add($mtabular) {
        $master = MasterThematicTabular::find($mtabular);
        $column = DetailTabular::where('master_id', $master->master_tabular_id)->get();
        return view('admin.tabular.adddetailthematic', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Tambah Detail Tabular Tematik'),
            'breadcrumb' => trans('Pengaturan'),
            'master' => $master,
            'column' => $column,
            'active' => 'tabular',
        ]);
    }

    public function store(Request $request, $mtabular) {
        $rules = [
            'detail_tabular_id' => 'required',
        ];
        $validatedData = $request->validate($rules);
        $validatedData['master_id'] = $mtabular;
        $validatedData['sum_value'] = ($request->sum_value ? true : false);
        $validatedData['created_by'] = Auth::user()->username;
        $validatedData['modified_by'] = Auth::user()->username;
        DetailThematicTabular::create($validatedData);
        return redirect('/admin/dthematic/' . $mtabular)->with('successMsg', trans('Berhasil menambahkan detail tabular tematik'));
    }
    public function edit($mtabular, $id) {
        $master = MasterThematicTabular::find($mtabular);
        $column = DetailTabular::where('master_id', $master->master_tabular_id)->get();
        $detail = DetailThematicTabular::find($id);
        return view('admin.tabular.editdetailthematic', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Ubah Detail Tabular Tematik'),
            'breadcrumb' => trans('Pengaturan'),
            'master' => $master,
            'column' => $column,
            'detail' => $detail,
            'active' => 'chart',
        ]);
    }

    public function update(Request $request, $mtabular, $id) {
        $rules = [
            'detail_tabular_id' => 'required',
        ];
        $validatedData = $request->validate($rules);
        $validatedData['sum_value'] = ($request->sum_value ? true : false);
        $validatedData['modified_by'] = Auth::user()->username;
        DetailThematicTabular::find($id)->update($validatedData);
        return redirect('/admin/dthematic/' . $mtabular)->with('successMsg', trans('Berhasil mengubah detail tabular tematik'));
    }

    public function destroy($mtabular, $id) {
        DetailThematicTabular::destroy($id);
        return redirect('/admin/dthematic/' . $mtabular)->with('successMsg', trans('Berhasil menghapus detail tabular tematik'));
    }
}
