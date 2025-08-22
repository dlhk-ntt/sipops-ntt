<?php

namespace App\Http\Controllers\Reference;

use App\Models\Kelembagaan;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class KelembagaanController extends Controller
{
    public function index() {
        return view('admin.referencedata.kelembagaan', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Kelembagaan'),
            'breadcrumb' => trans('Pengaturan'),
            'active' => 'referencedata',
            'data' => Kelembagaan::paginate(5),
        ]);
    }
}
