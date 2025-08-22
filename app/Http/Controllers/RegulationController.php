<?php

namespace App\Http\Controllers;

use App\Models\Regulation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegulationController extends Controller
{
    public function index() {
        $data = Regulation::get();
        return view('regulation.index', [
            'page_title' => trans('Daftar Regulasi'),
            'breadcrumb' => trans('Regulasi').'|'.trans('Daftar Regulasi'),
            'data' => $data,
        ]);
    }

    public function show($id) {
        $data = Regulation::find($id);
        if ($data->url)
            return redirect()->away($data->url);
        else if ($data->file)
            return view('regulation.show', [
                'data' => $data,
            ]);
    }

    public function manage() {
        $data = Regulation::paginate(5);
        return view('admin.regulation.index', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Regulasi'),
            'breadcrumb' => trans('Pengaturan'),
            'active' => 'regulation',
            'data' => $data,
        ]);
    }

    public function add() {
        return view('admin.regulation.add', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Tambah Regulasi'),
            'breadcrumb' => trans('Pengaturan'),
            'active' => 'regulation',
        ]);
    }

    public function store(Request $request) {
        $rules = [
            'name' => 'required',
            'file' => 'required_without:url',
            'url' => 'required_without:file',
        ];
        $destinationPath = 'file/regulation';
        $validatedData = $request->validate($rules);
        $validatedData['description'] = $request->description;
        $validatedData['created_by'] = Auth::user()->username;
        $validatedData['modified_by'] = Auth::user()->username;
        $file = $request->file('file');
        if ($file) {
            $file->move($destinationPath, $file->getClientOriginalName());
            $validatedData['file'] = $file->getClientOriginalName();
        } else $validatedData['file'] = '';
        Regulation::create($validatedData);
        return redirect('/admin/regulation')->with('successMsg', trans('Berhasil menambahkan regulasi'));
    }

    public function edit($id) {
        $data = Regulation::find($id);
        return view('admin.regulation.edit', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Ubah Regulasi'),
            'breadcrumb' => trans('Pengaturan'),
            'active' => 'regulation',
            'data' => $data,
        ]);
    }

    public function update(Request $request, $id) {
        // dd($request);
        $rules = [
            'name' => 'required',
            'old_file' => 'required_without:url',
            'url' => 'required_without:old_file',
        ];
        $destinationPath = 'file/regulation';
        $validatedData = $request->validate($rules);
        $validatedData['description'] = $request->description;
        $validatedData['modified_by'] = Auth::user()->username;
        $file = $request->file('file');
        if ($file) {
            $file->move($destinationPath, $file->getClientOriginalName());
            $validatedData['file'] = $file->getClientOriginalName();
        } else $validatedData['file'] = $request->old_file;
        // dd($validatedData);
        Regulation::find($id)->update($validatedData);
        return redirect('/admin/regulation')->with('successMsg', trans('Berhasil mengubah regulasi'));
    }

    public function destroy($id) {
        Regulation::destroy($id);
        return redirect('/admin/regulation')->with('successMsg', trans('Berhasil menghapus regulasi'));
    }
}
