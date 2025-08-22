<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ReferenceData;
use Illuminate\Http\Request;

class ReferenceDataController extends Controller
{
    public function index() {
        return view('admin.referencedata', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Data Referensi'),
            'breadcrumb' => trans('Pengaturan'),
            'active' => 'referencedata',
            'data' => ReferenceData::get()
        ]);
    }
}
