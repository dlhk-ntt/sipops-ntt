<?php

namespace App\Http\Controllers\Reference;

use App\Models\Provinsi;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProvinsiController extends Controller
{
    public function index() {
        return view('admin.referencedata.provinsi', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Provinsi'),
            'breadcrumb' => trans('Pengaturan'),
            'active' => 'referencedata',
            'data' => Provinsi::paginate(10),
        ]);
    }

    public function getlistprovinsi($term='') {
        if (strlen($term)) {
            $data = Provinsi::whereRaw('Lower(name) LIKE ?', '%' . strtolower($term) . '%')->select('id', 'name')->get();
            return response()->json($data);
        }
    }

    public function getprovinsi($id) {
        $data = Provinsi::where('id', $id)->select('id', 'name')->first();
        return response()->json($data);
    }
}
