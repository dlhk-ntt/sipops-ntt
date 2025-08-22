<?php

namespace App\Http\Controllers;

use App\Models\AppInfo;
use App\Models\Kabkota;
use App\Models\ShpFile;
use Illuminate\Http\Request;
use App\Models\ShpFileInteractive;
use Illuminate\Support\Facades\DB;

class MapController extends Controller
{
    public function index() {
        $regional = ShpFileInteractive::where(['is_regional' => 'yes'])->first();
        $map = ShpFileInteractive::where(['is_shown' => 'yes'])->get();
        return view('map.index', [
            'page_title' => trans('Peta Interaktif'),
            'breadcrumb' => trans('Peta Interaktif'),
            'regional' => $regional,
            'map' => $map
        ]);
    }

    public function land_access() {
        $land_access = json_decode(AppInfo::find(1)->select('landaccess_app')->first()['landaccess_app']);
        // dd($land_access);
        $regional = ShpFile::where(['is_regional' => 'yes'])->first();
        $map = ShpFile::where(['is_shown' => 'yes'])->first();
        return view('map.land_access', [
            'page_title' => trans('Akses Lahan'),
            'breadcrumb' => trans('Akses Lahan'),
            'regional' => $regional,
            'map' => $map,
            'land_access' => $land_access,
            'title_on_header' => false,
        ]);
    }

    public function iframe_landaccess() {
        $regional = ShpFile::where(['is_regional' => 'yes'])->first();
        $map = ShpFile::where(['is_shown' => 'yes'])->first();
        return view('map.iframe_landaccess', [
            'regional' => $regional,
            'map' => $map,
        ]);
    }

    public function iframe_interactive() {
        $regional = ShpFileInteractive::where(['is_regional' => 'yes'])->first();
        $map = ShpFileInteractive::where(['is_shown' => 'yes'])->first();
        return view('map.iframe_interactive', [
            'regional' => $regional,
            'map' => $map,
        ]);
    }

    public function sandbox() {
        return view('map.sandbox', [
            'page_title' => trans('Peta Interaktif') . ' (Dummy)',
            'breadcrumb' => trans('Peta Interaktif')
        ]);
    }

    public function sandbox_akseslahan() {
        return view('map.sandbox_akseslahan', [
            'page_title' => trans('Akses Lahan') . ' (Dummy)',
            'breadcrumb' => trans('Akses Lahan')
        ]);
    }

    public function sandbox_akseslahan2() {
        $kabkota = Kabkota::selectRaw("replace(name,'Kabupaten ','') as name2")->orderby('name2')->get();
        return view('map.sandbox_akseslahan2', [
            'page_title' => trans('Akses Lahan') . ' (Dummy)',
            'breadcrumb' => trans('Akses Lahan'),
            'kabkota' => $kabkota
        ]);
    }

    public function map_iframe() {
        return view('map.map_iframe2');
    }
}
