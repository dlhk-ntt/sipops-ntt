<?php

namespace App\Http\Controllers\Admin;

use App\Models\KpsGroup;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class KpsGroupController extends Controller
{
    public function index() {
        return view('admin.kpsgroup.index', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Kelompok KPS'),
            'breadcrumb' => trans('Pengaturan'),
            'active' => 'referencedata',
            'data' => KpsGroup::orderBy('id')->paginate(5),
        ]);
    }

    public function add() {
        return view('admin.kpsgroup.add', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Tambah Kelompok KPS'),
            'breadcrumb' => trans('Pengaturan'),
            'active' => 'referencedata'
        ]);
    }

    public function store(Request $request) {
        $rules = [
            'name' => 'unique:kps_groups|required',
        ];
        $validatedData = $request->validate($rules);
        $validatedData['description'] = $request->description;
        $validatedData['created_by'] = Auth::user()->username;
        $validatedData['modified_by'] = Auth::user()->username;
        KpsGroup::create($validatedData);
        return redirect('/admin/kpsgroup')->with('successMsg', trans('Berhasil menambahkan kelompok KPS'));
    }

    public function edit($id) {
        return view('admin.kpsgroup.edit', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Edit Kelompok KPS'),
            'breadcrumb' => trans('Pengaturan'),
            'data' => KpsGroup::find($id),
            'active' => 'referencedata'
        ]);
    }

    public function update(Request $request, $id) {
        $rules = [
            'name' => 'unique:kps_groups|required,name,' . $id,
        ];
        $validatedData = $request->validate($rules);
        $validatedData['description'] = $request->description;
        $validatedData['modified_by'] = Auth::user()->username;
        KpsGroup::find($id)->update($validatedData);
        return redirect('/admin/kpsgroup')->with('successMsg', trans('Berhasil mengubah kelompok KPS'));
    }

    public function destroy($id) {
        KpsGroup::destroy($id);
        return redirect('/admin/kpsgroup')->with('successMsg', trans('Berhasil menghapus kelompok KPS'));
    }
}
