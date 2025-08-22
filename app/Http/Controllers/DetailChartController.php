<?php

namespace App\Http\Controllers;

use App\Models\DetailChart;
use App\Models\MasterChart;
use Illuminate\Http\Request;
use App\Models\DetailTabular;
use App\Models\MasterTabular;
use Illuminate\Support\Facades\Auth;

class DetailChartController extends Controller
{
    public function index($mchart) {
        $master = MasterChart::find($mchart);
        $detail = DetailChart::where('master_id', $mchart)->orderBy('id')->paginate(5);
        return view('admin.chart.indexdetail', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Detail Grafik'),
            'breadcrumb' => trans('Pengaturan'),
            'active' => 'chart',
            'master' => $master,
            'detail' => $detail,
        ]);
    }

    public function add($mchart) {
        $master = MasterChart::find($mchart);
        $column = DetailTabular::where('master_id', $master->master_tabular_id)->get();
        return view('admin.chart.adddetail', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Tambah Detail Grafik'),
            'breadcrumb' => trans('Pengaturan'),
            'master' => $master,
            'column' => $column,
            'active' => 'chart',
        ]);
    }

    public function store(Request $request, $mchart) {
        $rules = [
            'detail_tabular_id' => 'required',
            'axis' => 'required',
        ];
        $validatedData = $request->validate($rules);
        $validatedData['master_id'] = $mchart;
        $validatedData['sum_value'] = ($request->sum_value ? true : false);
        $validatedData['created_by'] = Auth::user()->username;
        $validatedData['modified_by'] = Auth::user()->username;
        DetailChart::create($validatedData);
        return redirect('/admin/dchart/' . $mchart)->with('successMsg', trans('Berhasil menambahkan detail grafik'));
    }

    public function edit($mchart, $id) {
        $master = MasterChart::find($mchart);
        $column = DetailTabular::where('master_id', $master->master_tabular_id)->get();
        $detail = DetailChart::find($id);
        return view('admin.chart.editdetail', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Ubah Detail Grafik'),
            'breadcrumb' => trans('Pengaturan'),
            'master' => $master,
            'column' => $column,
            'detail' => $detail,
            'active' => 'chart',
        ]);
    }

    public function update(Request $request, $mchart, $id) {
        $rules = [
            'detail_tabular_id' => 'required',
            'axis' => 'required',
        ];
        $validatedData = $request->validate($rules);
        $validatedData['sum_value'] = ($request->sum_value ? true : false);
        $validatedData['modified_by'] = Auth::user()->username;
        DetailChart::find($id)->update($validatedData);
        return redirect('/admin/dchart/' . $mchart)->with('successMsg', trans('Berhasil mengubah detail grafik'));
    }

    public function destroy($mchart, $id) {
        DetailChart::destroy($id);
        return redirect('/admin/dchart/' . $mchart)->with('successMsg', trans('Berhasil menghapus detail grafik'));
    }
}
