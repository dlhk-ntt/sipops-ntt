<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Infobox;
use Illuminate\Http\Request;
use App\Models\DetailTabular;
use App\Models\MasterTabular;
use App\Models\ReferenceTabular;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class InfoboxController extends Controller
{
    public function index() {
        $data = Infobox::orderBy('id', 'desc')->paginate(5);
        return view('admin.infobox.index', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Kotak Info'),
            'breadcrumb' => trans('Pengaturan'),
            'active' => 'infobox',
            'data' => $data,
        ]);
    }

    public function getlistinfobox() {
        $data = Infobox::select('id', 'title')->get();
        return response()->json($data);
    }

    public function getinfobox($id) {
        $data = Infobox::where('id', $id)->select('id', 'title AS name')->first();
        return response()->json($data);
    }

    public function geninfobox($id) {
        $data = Infobox::find($id);
        $master = MasterTabular::find($data->master_tabular_id);
        $detail = DetailTabular::find($data->detail_tabular_id);
        $query = 'SELECT #FIELD# FROM #TABLE#';
        $field_name = strtolower(str_replace(str_split('\\/:*?"<>|(){}-'), '', str_replace(' ', '_', $detail->name)));
        if ($detail->datatype == 'reference')
            $field_name = "COUNT(DISTINCT " . $field_name . ") AS cnt";
        else if ($detail->datatype == 'integer')
            $field_name = "SUM(" . $field_name . ") AS cnt";
        else if ($detail->datatype == 'float')
            $field_name = "ROUND(SUM(" . $field_name . ")::numeric,2) AS cnt";
        else $field_name = "COUNT(" . $field_name . ") AS cnt";
        $query = str_replace('#FIELD#', $field_name, str_replace('#TABLE#', $master->table_name, $query));
        try {
            $amount = DB::select($query)[0]->cnt;
            $ret_data = [
                'color' => $data->color,
                'icon' => $data->icon,
                'title' => $data->title,
                'amount' => $amount
            ];
            return response()->json($ret_data);
        } catch (Exception $e) {
            dd($e);
        }       
    }

    public function add() {
        $tabular = MasterTabular::where('status', 'active')->get();
        return view('admin.infobox.add', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Tambah Kotak Info'),
            'breadcrumb' => trans('Pengaturan'),
            'active' => 'infobox',
            'tabular' => $tabular,
        ]);
    }

    public function store(Request $request) {
        $rules = [
            'title' => 'required',
            'color' => 'required',
            'master_tabular_id' => 'required',
            'detail_tabular_id' => 'required',
        ];
        $validatedData = $request->validate($rules);
        $validatedData['icon'] = $request->icon;
        $validatedData['sum_value'] = ($request->sum_value ? true : false);
        $validatedData['created_by'] = Auth::user()->username;
        $validatedData['modified_by'] = Auth::user()->username;
        Infobox::create($validatedData);
        return redirect('/admin/infobox')->with('successMsg', trans('Berhasil menambahkan kotak info'));
    }

    public function edit($id) {
        $data = Infobox::find($id);
        $tabular = MasterTabular::where('status', 'active')->get();
        $detaillist = DetailTabular::where('master_id', $data->master_tabular_id)->select(['id','name'])->get();
        return view('admin.infobox.edit', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Ubah Kotak Info'),
            'breadcrumb' => trans('Pengaturan'),
            'active' => 'infobox',
            'tabular' => $tabular,
            'data' => $data,
            'detaillist' => $detaillist,
        ]);
    }

    public function update(Request $request, $id) {
        $rules = [
            'title' => 'required',
            'color' => 'required',
            'master_tabular_id' => 'required',
            'detail_tabular_id' => 'required',
        ];
        $validatedData = $request->validate($rules);
        $validatedData['icon'] = $request->icon;
        $validatedData['sum_value'] = ($request->sum_value ? true : false);
        $validatedData['modified_by'] = Auth::user()->username;
        Infobox::find($id)->update($validatedData);
        return redirect('/admin/infobox')->with('successMsg', trans('Berhasil mengubah kotak info'));
    }

    public function destroy($id) {
        Infobox::destroy($id);
        return redirect('/admin/infobox')->with('successMsg', trans('Berhasil menghapus kotak info'));
    }
}
