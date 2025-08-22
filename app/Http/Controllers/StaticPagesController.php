<?php

namespace App\Http\Controllers;

use App\Models\Inbox;
use App\Models\AppInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class StaticPagesController extends Controller
{
    public function about() {
        $data = AppInfo::find(1);
        return view('static.about', [
            'page_title' => trans('Tentang').' '.Cache::get('app')->code,
            'breadcrumb' => trans('Tentang').'|'.trans('Tentang').' '.Cache::get('app')->code,
            'data' => $data, 
        ]);
    }

    public function guides() {
        $data = AppInfo::find(1);
        return view('static.guides', [
            'page_title' => trans('Panduan'),
            'breadcrumb' => trans('Tentang').'|'.trans('Panduan'),
            'data' => $data,
        ]);
    }

    public function show_guide($type) {
        $data = AppInfo::find(1);
        return view('static.guide', [ 
            'data' => $data,
            'type' => $type,
        ]);
    }

    public function contact() {
        return view('static.contact', [
            'page_title' => trans('Hubungi Kami'),
            'breadcrumb' => trans('Tentang').'|'.trans('Hubungi Kami'),
        ]);
    }

    public function save_inbox(Request $request) {
        $notif = new NotificationController();
        $rules = [
            'name' => 'required',
            'company_name' => 'required',
            'email' => 'required|email:dns',
            'type' => 'required',
            'title' => 'required',
            'body' => 'required',
        ];
        $validatedData = $request->validate($rules);
        $validatedData['contact_no'] = $request->contact_no;
        $validatedData['created_by'] = 'system';
        $validatedData['modified_by'] = 'system';
        // dd($validatedData);
        $id_inbox = Inbox::create($validatedData)->id;
        $notif->genNotification('inbox', 'insert', $id_inbox);
        // send email to admin
        return redirect('/contact')->with('successMsg', trans('Berhasil menyimpan pesan'));
    }

    public function appinfo() {
        $data = AppInfo::find(1);
        return view('admin.appinfo', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Info Aplikasi'),
            'breadcrumb' => trans('Pengaturan'),
            'active' => 'appinfo',
            'data' => $data,
        ]);
    }

    public function update(Request $request) {
        // dd($request);
        $rules = [
            'code' => 'required',
            'name' => 'required',
            'description' => 'required',
        ];
        $destinationPathLogo = 'img';
        $destinationPathGuide = 'file/guide';
        $validatedData = $request->validate($rules);
        $validatedData['phone'] = $request->phone;
        $validatedData['whatsapp'] = $request->whatsapp;
        $validatedData['email'] = $request->email;
        $validatedData['facebook'] = $request->facebook;
        $validatedData['twitter'] = $request->twitter;
        $validatedData['instagram'] = $request->instagram;
        $validatedData['youtube'] = $request->youtube;
        $validatedData['tiktok'] = $request->tiktok;
        $validatedData['modified_by'] = Auth::user()->username;
        $filelogo = $request->file('logo');
        if ($filelogo) {
            $filelogo->move($destinationPathLogo, $filelogo->getClientOriginalName());
            $validatedData['logo'] = $filelogo->getClientOriginalName();
        } else if ($request->cur_logo == '')
            $validatedData['logo'] = '';
        else $validatedData['logo'] = $request->cur_logo;
        $filemp4 = $request->file('guide_mp4');
        if ($filemp4) {
            $filemp4->move($destinationPathGuide, $filemp4->getClientOriginalName());
            $validatedData['guide_mp4'] = $filemp4->getClientOriginalName();
        } else if ($request->cur_guide_mp4 == '')
            $validatedData['guide_mp4'] = '';
        else $validatedData['guide_mp4'] = $request->cur_guide_mp4;
        $filepdf = $request->file('guide_pdf');
        if ($filepdf) {
            $filepdf->move($destinationPathGuide, $filepdf->getClientOriginalName());
            $validatedData['guide_pdf'] = $filepdf->getClientOriginalName();
        } else if ($request->cur_guide_pdf == '')
            $validatedData['guide_pdf'] = '';
        else $validatedData['guide_pdf'] = $request->cur_guide_pdf;
        // dd($validatedData);
        AppInfo::find(1)->update($validatedData);
        Cache::pull('app');
        Cache::rememberForever('app', function () {
            return DB::table('app_infos')->select(['name','code','logo'])->first();
        });
        return redirect('/admin/appinfo')->with('successMsg', trans('Berhasil mengubah info aplikasi'));
    }

    public function landaccess() {
        $data = AppInfo::find(1);
        return view('admin.landaccess', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Integrasi dengan Aplikasi Akses Lahan'),
            'breadcrumb' => trans('Pengaturan'),
            'active' => 'landaccess',
            'data' => $data,
        ]);
    }

    public function update_landaccess(Request $request) {
        $data['addr'] = (strlen($request->la_addr) ? $request->la_addr : "");
        $data['lat'] = $request->la_lat;
        $data['long'] = $request->la_long;
        $data['zoom'] = $request->la_zoom;
        $validatedData['landaccess_app'] = json_encode($data);
        $validatedData['modified_by'] = Auth::user()->username;
        AppInfo::find(1)->update($validatedData);
        return redirect('/admin/landaccess')->with('successMsg', trans('Berhasil mengubah pengaturan integrasi dengan aplikasi akses lahan'));
    }
}
