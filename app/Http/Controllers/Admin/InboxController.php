<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inbox;
use Illuminate\Http\Request;

class InboxController extends Controller
{
    public function index() {
        $data = Inbox::orderBy('created_at', 'desc')->get();
        return view('admin.inbox.index', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Kotak Masuk Pengunjung'),
            'breadcrumb' => trans('Pengaturan'),
            'active' => 'inbox',
            'data' => $data,
        ]);
    }

    public function detail($id) {
        $data = Inbox::find($id);
        return view('admin.inbox.detail', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Detail Pesan Pengunjung'),
            'breadcrumb' => trans('Pengaturan'),
            'active' => 'inbox',
            'data' => $data,
        ]);
    }
}
