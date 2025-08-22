<?php

namespace App\Http\Controllers\Reference;

use App\Models\KupsClass;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class KupsClassController extends Controller
{
    public function index() {
        return view('admin.referencedata.kupsclass', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Kelas KUPS'),
            'breadcrumb' => trans('Pengaturan'),
            'active' => 'referencedata',
            'data' => KupsClass::paginate(5),
        ]);
    }
}
