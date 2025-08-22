<?php

namespace App\Http\Controllers\Reference;

use App\Models\PSScheme;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PSSchemeController extends Controller
{
    public function index() {
        return view('admin.referencedata.psscheme', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Skema Perhutanan Sosial'),
            'breadcrumb' => trans('Pengaturan'),
            'active' => 'referencedata',
            'data' => PSScheme::paginate(5),
        ]);
    }
}
