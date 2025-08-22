<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MasterTabular;
use App\Models\MasterThematicTabular;
use Illuminate\Support\Facades\Auth;

class MasterThematicTabularController extends Controller
{
    public function add() {
        $tabular = MasterTabular::where('status', 'active')->orderBy('id')->get();
        return view('admin.tabular.addmasterthematic', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Tambah Master Tabular Tematik'),
            'breadcrumb' => trans('Pengaturan'),
            'active' => 'tabular',
            'tabular' => $tabular,
        ]);
    }

    public function store(Request $request) {
        $rules = [
            'name' => 'required',
            'master_tabular_id' => 'required'
        ];
        $validatedData = $request->validate($rules);
        $validatedData['description'] = $request->description;
        $validatedData['status'] = 'active';
        $validatedData['created_by'] = Auth::user()->username;
        $validatedData['modified_by'] = Auth::user()->username;
        MasterThematicTabular::create($validatedData);
        return redirect('/admin/tabular?tab=thematic')->with('successMsg', trans('Berhasil menambahkan master tabular tematik'));
    }

    public function edit($id) {
        $tabular = MasterTabular::where('status', 'active')->orderBy('id')->get();
        return view('admin.tabular.editmasterthematic', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Ubah Master Tabular Tematik'),
            'breadcrumb' => trans('Pengaturan'),
            'data' => MasterThematicTabular::find($id),
            'active' => 'tabular',
            'tabular' => $tabular,
        ]);
    }

    public function update(Request $request, $id) {
        $rules = [
            'name' => 'required',
            'master_tabular_id' => 'required'
        ];
        $validatedData = $request->validate($rules);
        $validatedData['description'] = $request->description;
        $validatedData['status'] = $request->status ? 'active' : 'inactive';
        $validatedData['modified_by'] = Auth::user()->username;
        MasterThematicTabular::find($id)->update($validatedData);
        return redirect('/admin/tabular?tab=thematic')->with('successMsg', trans('Berhasil mengubah master tabular tematik'));
    }

    public function destroy($id) {
        MasterThematicTabular::destroy($id);
        return redirect('/admin/tabular?tab=thematic')->with('successMsg', trans('Berhasil menghapus master tabular tematik'));
    }
}
