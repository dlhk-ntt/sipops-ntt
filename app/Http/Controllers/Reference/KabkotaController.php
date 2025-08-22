<?php

namespace App\Http\Controllers\Reference;

use App\Models\Kabkota;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class KabkotaController extends Controller
{
    public function index() {
        return view('admin.referencedata.kabkota', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Kabupaten/Kota'),
            'breadcrumb' => trans('Pengaturan'),
            'active' => 'referencedata',
            'data' => Kabkota::paginate(10),
        ]);
    }

    public function getjson() {
        $data = Kabkota::select('name','capital','capital_lat','capital_long')->get();
        return response()->json($data);
    }

    public function getlistkabkota($term='', $provid='') {
        if (strlen($term)) {
            if (strlen($provid)) {
                $data = Kabkota::whereRaw('Lower(name) LIKE ?', '%' . strtolower($term) . '%')->where('provinsi_id', $provid)->select('id', 'name')->get();
            } else {
                $data = Kabkota::whereRaw('Lower(name) LIKE ?', '%' . strtolower($term) . '%')->select('id', 'name')->get();
            }
        }
        return response()->json($data);
    }

    public function getkabkota($id) {
        $data = Kabkota::where('id', $id)->select('id', 'name')->first();
        return response()->json($data);
    }
}
