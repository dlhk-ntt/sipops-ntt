<?php

namespace App\Http\Controllers;

use App\Models\DetailChart;
use App\Models\MasterChart;
use Illuminate\Http\Request;
use App\Models\MasterTabular;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class MasterChartController extends Controller
{
    public function index() {
        $data = MasterChart::orderBy('status', 'asc')->orderBy('id')->paginate(5);
        return view('admin.chart.index', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Struktur Grafik'),
            'breadcrumb' => trans('Pengaturan'),
            'active' => 'chart',
            'data' => $data,
        ]);
    }

    public function add() {
        $tabular = MasterTabular::where('status', 'active')->orderBy('id')->get();
        return view('admin.chart.addmaster', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Tambah Master Grafik'),
            'breadcrumb' => trans('Pengaturan'),
            'active' => 'chart',
            'tabular' => $tabular,
        ]);
    }

    public function store(Request $request) {
        $rules = [
            'name' => 'required',
            'chart_type' => 'required',
            'master_tabular_id' => 'required'
        ];
        $validatedData = $request->validate($rules);
        $validatedData['description'] = ($request->description ? $request->description : $request->name);
        $validatedData['status'] = 'active';
        $validatedData['created_by'] = Auth::user()->username;
        $validatedData['modified_by'] = Auth::user()->username;
        MasterChart::create($validatedData);
        return redirect('/admin/chart')->with('successMsg', trans('Berhasil menambahkan master grafik'));
    }

    public function edit($id) {
        $tabular = MasterTabular::where('status', 'active')->orderBy('id')->get();
        return view('admin.chart.editmaster', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Edit Master Grafik'),
            'breadcrumb' => trans('Pengaturan'),
            'data' => MasterChart::find($id),
            'active' => 'chart',
            'tabular' => $tabular,
        ]);
    }

    public function update(Request $request, $id) {
        $rules = [
            'name' => 'required',
            'chart_type' => 'required',
            'master_tabular_id' => 'required'
        ];
        $validatedData = $request->validate($rules);
        $validatedData['description'] = $request->description;
        $validatedData['status'] = ($request->status ? 'active' : 'inactive');
        $validatedData['modified_by'] = Auth::user()->username;
        MasterChart::find($id)->update($validatedData);
        return redirect('/admin/chart')->with('successMsg', trans('Berhasil mengubah master grafik'));
    }

    public function destroy($id) {
        $cntDtl = DetailChart::where('master_id', $id)->select(DB::raw('COUNT(detail_charts.id) AS cnt'))->first();
        if ($cntDtl->cnt > 0) {
            return redirect()->back()->with('errorMsg', trans('Tindakan ini tidak dapat dilakukan') . '. ' . trans('Masih terdapat detail grafik untuk master grafik terpilih'));    
        }
        MasterChart::destroy($id);
        return redirect('/admin/chart')->with('successMsg', trans('Berhasil menghapus master grafik'));
    }
}
