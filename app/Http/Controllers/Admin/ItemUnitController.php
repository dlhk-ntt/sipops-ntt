<?php

namespace App\Http\Controllers\Admin;

use App\Models\ItemUnit;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class ItemUnitController extends Controller
{
    public function index() {
        return view('admin.unit.index', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Satuan Barang'),
            'breadcrumb' => trans('Pengaturan'),
            'active' => 'referencedata',
            'data' => ItemUnit::orderBy('name')->paginate(5),
        ]);
    }

    public function add() {
        return view('admin.unit.add', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Tambah Satuan'),
            'breadcrumb' => trans('Pengaturan'),
            'active' => 'referencedata'
        ]);
    }

    public function store(Request $request) {
        $rules = [
            'code' => 'unique:item_units|required',
            'name' => 'required'
        ];
        $validatedData = $request->validate($rules);
        $validatedData['created_by'] = Auth::user()->username;
        $validatedData['modified_by'] = Auth::user()->username;
        ItemUnit::create($validatedData);
        return redirect('/admin/unit')->with('successMsg', trans('Berhasil menambahkan satuan'));
    }

    public function edit($id) {
        return view('admin.unit.edit', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Edit Satuan'),
            'breadcrumb' => trans('Pengaturan'),
            'data' => ItemUnit::find($id),
            'active' => 'referencedata'
        ]);
    }

    public function update(Request $request, $id) {
        $rules = [
            'code' => 'required|unique:item_units,code,' . $id,
            'name' => 'required',
        ];
        $validatedData = $request->validate($rules);
        $validatedData['modified_by'] = Auth::user()->username;
        ItemUnit::find($id)->update($validatedData);
        return redirect('/admin/unit')->with('successMsg', trans('Berhasil mengubah satuan'));
    }

    public function destroy($id) {
        ItemUnit::destroy($id);
        return redirect('/admin/unit')->with('successMsg', trans('Berhasil menghapus satuan'));
    }
}
