<?php

namespace App\Http\Controllers;

use App\Models\Dashboard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Contracts\Session\Session;

class HomeController extends Controller
{
    public function index() {
        Cache::rememberForever('app', function () {
            return DB::table('app_infos')->select(['name','code','logo'])->first();
        });
        return view('home', [
            'page_title' => trans('Beranda'),
            'breadcrumb' => '',
            'title_on_header' => false,
        ]);
    }

    public function index_custom() {
        Cache::rememberForever('app', function () {
            return DB::table('app_infos')->select(['name','code','logo'])->first();
        });
        $data = Dashboard::find(1);
        return view('home_custom', [
            'page_title' => trans('Beranda'),
            'breadcrumb' => '',
            'title_on_header' => false,
            'data' => $data,
        ]);
    }

    public function customdashboard() {
        $data = Dashboard::find(1);
        return view('admin.dashboard', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Kustomisasi Dashboard'),
            'breadcrumb' => trans('Pengaturan'),
            'active' => 'dashboard',
            'data' => $data,
        ]);
    }

    public function updatecustomdashboard(Request $request) {
        // dd($request);
        $destinationPath = 'img/carousel';
        $lstCarousel = [];
        $lstInfobox = [];
        $lstChart = [];
        $lstArticle = [];
        for ($i=1; $i<=$request->cnt_slider; $i++) {
            $item = [];
            $file = $request->file('file_slider_' . $i);
            $title = $request['title_slider_' . $i];
            $description = $request['description_slider_' . $i];
            $url = $request['url_slider_' . $i];
            if ($file || $title || $description || $url) {
                if ($file) {
                    $file->move($destinationPath, $file->getClientOriginalName());
                    $item['file'] = $file->getClientOriginalName();
                } else if ($request['cur_file_slider_' . $i] == '') {
                    $item['file'] = '';
                } else $item['file'] = $request['cur_file_slider_' . $i];
                $item['title'] = $request['title_slider_' . $i];
                $item['description'] = $request['description_slider_' . $i];
                $item['url'] = $request['url_slider_' . $i];
                array_push($lstCarousel, $item);
            }
        }
        for ($i=1; $i<=$request->cnt_infobox; $i++) {
            $infobox = $request['hdn_infobox_' . $i];
            if ($infobox) array_push($lstInfobox, $infobox);
        }
        for ($i=1; $i<=$request->cnt_chart; $i++) {
            $chart = $request['hdn_chart_' . $i];
            if ($chart) array_push($lstChart, $chart);
        }
        for ($i=1; $i<=$request->cnt_article; $i++) {
            $article = $request['hdn_article_' . $i];
            if ($article) array_push($lstArticle, $article);
        }
        $validatedData['carousel'] = json_encode($lstCarousel);
        $validatedData['infobox'] = json_encode($lstInfobox);
        $validatedData['chart'] = json_encode($lstChart);
        $validatedData['article'] = json_encode($lstArticle);
        $validatedData['modified_by'] = Auth::user()->username;
        // dd($validatedData);
        Dashboard::find(1)->update($validatedData);
        return redirect('/admin/dashboard')->with('successMsg', trans('Berhasil mengubah konten dashboard'));
    }
}
