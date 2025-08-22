<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeAdminController extends Controller
{
    public function __construct() {
        $this->middleware(['auth', 'admin']);
    }

    public function index() {
        return view('admin.index', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Pengaturan Aplikasi'),
            'breadcrumb' => trans('Pengaturan'),
            'active' => ''
        ]);
    }
}
