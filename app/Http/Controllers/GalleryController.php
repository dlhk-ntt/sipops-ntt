<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GalleryController extends Controller
{
    public function index() {
        $data = Gallery::where('status', 'published')->orderBy('published_at', 'desc')->paginate(8);
        return view('gallery.index', [
            'page_title' => trans('Galeri'),
            'breadcrumb' => trans('Galeri'),
            'data' => $data,
            'urlmanage' => '/gallery/manage',
            'ismanagedbyeditor' => false,
        ]);
    }

    public function show(Gallery $gallery) {
        return view('gallery.show', [
            'page_title' => $gallery->title,
            'breadcrumb' => trans('Gallery'),
            'gallery' => $gallery
        ]);
    }

    public function manage() {
        switch (Auth::user()->role) {
            case "admin": $data = Gallery::orderBy('published_at', 'desc')->paginate(10); break;
            case "editor": $data = Gallery::where('user_id', Auth::user()->id)->orderBy('published_at', 'desc')->paginate(10); break;
        }
        return view('gallery.manage', [
            'page_title' => trans('Kelola Galeri'),
            'breadcrumb' => trans('Galeri').'|'.trans('Kelola Galeri'),
            'data' => $data,
        ]);
    }

    public function add() {
        return view('gallery.add', [
            'page_title' => trans('Tambah Galeri'),
            'breadcrumb' => trans('Galeri').'|'.trans('Kelola Galeri'),
        ]);
    }

    public function store(Request $request) {
        $datval = new DataValidationController();
        $rules = [
            'title' => 'required',
            'slug' => 'required|unique:galleries',
            'body' => 'required'
        ];
        $destinationPath = 'img/headline_gallery';
        $validatedData = $request->validate($rules);
        $validatedData['user_id'] = Auth::user()->id;
        $validatedData['description'] = $request->description;
        $validatedData['created_by'] = Auth::user()->username;
        $validatedData['modified_by'] = Auth::user()->username;
        $file = $request->file('headline_image');
        if ($file) {
            $file->move($destinationPath, $file->getClientOriginalName());
            $validatedData['headline_image'] = $file->getClientOriginalName();
        } else $validatedData['headline_image'] = "";
        if (Auth::user()->role == "editor") {
            $validatedData['status'] = "new";
            $validatedData['published_at'] = null;
            $msg = trans('Data sudah berhasil ditambahkan, menunggu validasi dari admin');
        } else {
            $validatedData['status'] = "published";
            $validatedData['published_at'] = now();
            $msg = trans('Berhasil menambahkan galeri');
        }
        $id_article = Gallery::create($validatedData)->id;
        if (Auth::user()->role == 'editor') {
            $param = array('id' => strval($id_article), 'type' => 'insert', 'detail' => $validatedData);
            $datval->genDataValidation('galeri', 'insert', json_encode($param));
        }
        return redirect('/gallery/manage')->with('successMsg', $msg);
    }

    public function upload(Request $request) {
        $destinationPath = 'img/gallery';
        if ($request->hasFile('upload')) {
            $file = $request->file('upload');
            $originName = $file->getClientOriginalName();
            $fileName = pathInfo($originName, PATHINFO_FILENAME);
            $ext = $file->getClientOriginalExtension();
            $fileName = $fileName . '_' . time() . '.' . $ext;
            $file->move($destinationPath, $fileName);
            $CKEditorFuncNum = $request->input('CKEditorFuncNum');
            $url = asset('img/gallery/' . $fileName);
            $msg = 'Image uploaded successfully';
            $response = "<script>window.parent.CKEDITOR.tools.callFunction($CKEditorFuncNum, '$url', '$msg')</script>";

            @header('Content-type: text/html; charset=utf-8');
            echo $response;
        }
    }

    public function edit($id) {
        $data = Gallery::find($id);
        return view('gallery.edit', [
            'page_title' => trans('Ubah Galeri'),
            'breadcrumb' => trans('Galeri').'|'.trans('Kelola Galeri'),
            'data' => $data,
        ]);
    }

    public function update(Request $request, $id) {
        $datval = new DataValidationController();
        $rules = [
            'title' => 'required',
            'slug' => 'required|unique:articles,slug,' . $id,
            'body' => 'required'
        ];
        $destinationPath = 'img/headline_gallery';
        $validatedData = $request->validate($rules);
        $validatedData['description'] = $request->description;
        $validatedData['modified_by'] = Auth::user()->username;
        $file = $request->file('headline_image');
        if ($file) {
            $file->move($destinationPath, $file->getClientOriginalName());
            $validatedData['headline_image'] = $file->getClientOriginalName();
        } else if ($request->cur_headline_image == '')
            $validatedData['headline_image'] = "";
        else $validatedData['headline_image'] = $request->cur_headline_image;
        if (Auth::user()->role == "editor") {
            $param = array('id' => $id, 'type' => 'update', 'detail' => $validatedData);
            $datval->genDataValidation('galeri', 'update', json_encode($param));
            $msg = trans('Menunggu validasi dari admin untuk perubahan data');
        } else {
            Gallery::find($id)->update($validatedData);
            $msg = trans('Berhasil mengubah galeri');
        }
        return redirect('/gallery/manage')->with('successMsg', $msg);
    }

    public function destroy($id) {
        $datval = new DataValidationController();
        if (Auth::user()->role == 'editor') {
            $param = array('id' => $id, 'type' => 'delete', 'detail' => '');
            $datval->genDataValidation('galeri', 'delete', json_encode($param));
            $msg = trans('Menunggu validasi dari admin untuk penghapusan data');
        } else {
            Gallery::destroy($id);
            $msg = trans('Berhasil menghapus galeri');
        }
        return redirect('/gallery/manage')->with('successMsg', $msg);
    }
}
