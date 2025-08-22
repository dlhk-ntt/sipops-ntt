<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\InputTabular;
use Illuminate\Http\Request;
use App\Models\DetailTabular;
use App\Models\MasterTabular;
use App\Models\DataValidation;
use App\Models\ReferenceTabular;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\DetailThematicTabular;
use App\Models\MasterThematicTabular;
use App\Http\Controllers\DataValidationController;

class TabularController extends Controller
{
    public function index() {
        $data = MasterTabular::where('table_name','<>','')->where('is_generated', 'yes')->where('status', 'active')->orderBy('id')->paginate(5);
        $data2 = MasterThematicTabular::where('status', 'active')->orderBy('id')->paginate(5);
        return view('tabular.index', [
            'page_title' => trans('Tabular'),
            'breadcrumb' => trans('Data').'|'.trans('Tabular'),
            'data' => $data,
            'data2' => $data2,
            'urlmanage' => '/tabular/manage',
            'ismanagedbyeditor' => true,
        ]);
    }

    public function detail($id) {
        $master = MasterTabular::find($id);
        $detail = DetailTabular::where('master_id', $id)->orderBy('order')->get();
        $joins = [];
        $sel_fields = [];
        $where = "status='published'";
        foreach ($detail as $dt) {
            $field_name = strtolower(str_replace(str_split('\\/:*?"<>|(){}-'), '', str_replace(' ', '_', $dt->name)));
            if ($dt->datatype == 'reference') {
                $ref = ReferenceTabular::where('detail_id', $dt->id)->first();
                array_push($sel_fields, $ref->reference_table .  ".name AS " . $field_name);
                array_push($joins, "LEFT JOIN " . $ref->reference_table . " ON " . $master->table_name . "." . $field_name . " = " . $ref->reference_table . ".id");
            } else {
                array_push($sel_fields, $field_name);
            }
        }
        $qry = "SELECT " . $master->table_name . ".id, user_id, status, " . implode(",", $sel_fields) . " FROM " . $master->table_name . " " . (count($joins) ? implode(" ", $joins) : "") . " WHERE " . $where . " ORDER BY " . $master->table_name . ".id;";
        $data = DB::select($qry);
        return view('tabular.detail', [
            'page_title' => trans('Detail Tabular'),
            'breadcrumb' => trans('Data').'|'.trans('Tabular').'|'.trans('Detail Tabular'),
            'master' => $master,
            'detail' => $detail,
            'data' => $data,
        ]);
    }

    public function detailthematic($id) {
        $master = MasterThematicTabular::find($id);
        $detail = DetailThematicTabular::where('master_id', $id)->get();
        $query = 'SELECT #FIELD# FROM #TABLE# #JOIN# #GROUP# #ORDER#';
        $fields = [];
        $used_fields = [];
        $colnames = [];
        $join = [];
        $nogroup = [];
        foreach ($detail as $dt) {
            $field_name = strtolower(str_replace(str_split('\\/:*?"<>|(){}-'), '', str_replace(' ', '_', $dt->detailtabular->name)));
            if ($dt->detailtabular->datatype == 'reference') {
                $ref = ReferenceTabular::where('detail_id', $dt->detailtabular->id)->first();
                array_push($join, 'INNER JOIN ' . $ref->reference_table . ' ON main.' . $field_name . ' = ' . $ref->reference_table . '.id');
                array_push($fields, $ref->reference_table.'.name AS ' . $field_name);
                array_push($colnames, $dt->detailtabular->name);
                array_push($used_fields, $ref->reference_table.'.name');
                if ($dt->sum_value) {
                    array_push($colnames, "Jumlah " . $dt->detailtabular->name);
                    array_push($fields, 'COUNT(' . $field_name . ') AS cnt_' . $field_name);
                    array_push($nogroup, $field_name);
                }
            } else {
                array_push($used_fields, $field_name);
                if ($dt->sum_value) {
                    array_push($colnames, "Jumlah " . $dt->detailtabular->name);
                    array_push($nogroup, $field_name);                    if (in_array($dt->detailtabular->datatype, ['integer', 'float'])) {
                        array_push($fields, 'SUM(' . $field_name . ') AS sum_' . $field_name);
                    } else {
                        array_push($fields, 'COUNT(' . $field_name . ') AS cnt_' . $field_name);
                    }
                } else {
                    array_push($fields, $field_name);
                    array_push($colnames, $dt->detailtabular->name);
                }
            }
        }
        $group = array_diff($used_fields, $nogroup);
        $query = str_replace('#FIELD#', implode(',', $fields), str_replace('#TABLE#', $master->mastertabular->table_name . ' AS main', $query));
        if (count($join)) $join2 = implode(' ', $join); else $join2 = '';
        if (count($group)) {
            $group2 = 'GROUP BY ' . implode(',', $group);
            $order = 'ORDER BY ' . implode(',', $group);
        } else {
            $group2 = '';
            $order = 'ORDER BY main.id';
        }
        $query = str_replace('#JOIN#', $join2, $query);
        $query = str_replace('#GROUP#', $group2, $query);
        $query = str_replace('#ORDER#', $order, $query);
        try {
            $data = DB::select($query);
            return view('tabular.detailthematic', [
                'page_title' => trans('Detail Tabular Tematik'),
                'breadcrumb' => trans('Data').'|'.trans('Tabular').'|'.trans('Detail Tabular Tematik'),
                'master' => $master,
                'detail' => $detail,
                'data' => $data,
                'colnames' => $colnames,
            ]);    
        } catch (Exception $e) {
            return redirect()->back()->with('errorMsg', trans('Terjadi kesalahan'));
        }
    }

    public function manage() {
        $data = MasterTabular::where('table_name','<>','')->where('is_generated', 'yes')->where('status', 'active')->orderBy('id')->paginate(5);
        return view('tabular.manage', [
            'page_title' => trans('Kelola Tabular'),
            'breadcrumb' => trans('Data').'|'.trans('Tabular').'|'.trans('Kelola Tabular'),
            'data' => $data,
        ]);
    }

    public function managedetail($id) {
        $master = MasterTabular::where('id', $id)->first();
        $detail = DetailTabular::where('master_id', $id)->orderBy('order')->get();
        // $data = DB::table($master->table_name)->get();
        $joins = [];
        $sel_fields = [];
        $where = '1=1';
        foreach ($detail as $dt) {
            $field_name = strtolower(str_replace(str_split('\\/:*?"<>|(){}-'), '', str_replace(' ', '_', $dt->name)));
            if ($dt->datatype == 'reference') {
                $ref = ReferenceTabular::where('detail_id', $dt->id)->first();
                array_push($sel_fields, $ref->reference_table . ".name AS " . $field_name);
                array_push($joins, "LEFT JOIN " . $ref->reference_table . " ON " . $master->table_name . "." . $field_name . " = " . $ref->reference_table . ".id");
            } else {
                array_push($sel_fields, $field_name);
            }
        }
        if (Auth::user()->role == 'editor') $where .= " AND (status='published' OR user_id=" . Auth::user()->id . ")";
        $qry = "SELECT " . $master->table_name . ".id, user_id, status, " . implode(",", $sel_fields) . " FROM " . $master->table_name . " " . (count($joins) ? implode(" ", $joins) : "") . " WHERE " . $where . " ORDER BY " . $master->table_name . ".id;";
        $data = DB::select($qry);
        return view('tabular.managedetail', [
            'page_title' => trans('Kelola Tabular'),
            'breadcrumb' => trans('Data').'|'.trans('Tabular').'|'.trans('Kelola Tabular'),
            'master' => $master,
            'detail' => $detail,
            'data' => $data,
        ]);
    }

    public function add($id) {
        $master = MasterTabular::where('id', $id)->first();
        $detail = DetailTabular::where('master_id', $id)
                    ->leftJoin('reference_tabulars', 'detail_tabulars.id','=','reference_tabulars.detail_id')
                    ->orderBy('order')
                    ->get(['detail_tabulars.id', 'name', 'datatype', 'reference_table', 'keyfield']);
        $arrReferences = [];
        foreach ($detail as $dt) {
            if ($dt->reference_table) {
                $reference = DB::table($dt->reference_table)->get();
                $arrReferences[$dt->id] = json_encode($reference);
            }
        }
        return view('tabular.add', [
            'page_title' => trans('Tambah Data Tabular'),
            'breadcrumb' => trans('Data').'|'.trans('Tabular').'|'.trans('Kelola Tabular').'|'.trans('Tambah Data Tabular'),
            'master' => $master,
            'detail' => $detail,
            'arr_reference' => $arrReferences,
        ]);
    }

    public function store(Request $request, $id) {
        $datval = new DataValidationController();
        // dd($request);
        $master = MasterTabular::where('id', $id)->first();
        // $data['master_id'] = $id;
        // $data['user_id'] = Auth::user()->id;
        // $data['created_by'] = Auth::user()->username;
        // $data['modified_by'] = Auth::user()->username;
        // if (Auth::user()->role == 'editor') {
        //     $data['status'] = 'new';
        //     $data['published_at'] = null;
        // } else {
        //     $data['status'] = 'published';
        //     $data['published_at'] = now();
        // }
        // $fields = explode(',', $request->hdn_fields);
        // foreach ($fields as $f) {
        //     $f2 = explode(':', $f);
        //     $data['detail_id'] = $f2[0];
        //     $data['value'] = $request["inp_" . $f2[0]];
        //     InputTabular::create($data);
        //     // var_dump($data);
        //     // echo "<hr>";
        // }
        $data = [];
        $fields = explode(',', $request->hdn_fields);
        foreach ($fields as $f) {
            $f2 = explode(':', $f);
            $data[$f2[0]] = $request['inp_' . $f2[0]];
        }
        $data['user_id'] = Auth::user()->id;
        $data['created_by'] = Auth::user()->username;
        $data['created_date'] = now();
        $data['modified_by'] = Auth::user()->username;
        $data['modified_date'] = now();
        if (Auth::user()->role == 'editor') {
            $data['status'] = 'new';
            $data['published_at'] = null;
            // insert into data_validations
            $msg = trans('Data sudah berhasil ditambahkan, menunggu validasi dari admin');
        } else {
            $data['status'] = 'published';
            $data['published_at'] = now();
            $msg = trans('Berhasil menambahkan data tabular');
        }
        DB::table($master->table_name)->insert($data);
        $id_tabular = DB::getPdo()->lastInsertId();
        if (Auth::user()->role == 'editor') {
            $param = array('id' => $id_tabular, 'type' => 'insert', 'tabular' => $id, 'table' => $master->table_name, 'detail' => $data);
            $datval->genDataValidation('tabular', 'insert', json_encode($param));
        }
        return redirect('/tabular/manage/' . $id)->with('successMsg', $msg);
    }

    public function edit($id, $data_id) {
        $master = MasterTabular::where('id', $id)->first();
        $detail = DetailTabular::where('master_id', $id)
                    ->leftJoin('reference_tabulars', 'detail_tabulars.id','=','reference_tabulars.detail_id')
                    ->orderBy('order')
                    ->get(['detail_tabulars.id', 'name', 'datatype', 'reference_table', 'keyfield']);
        $data = DB::table($master->table_name)->where('id', $data_id)->first();
        $arrReferences = [];
        foreach ($detail as $dt) {
            if ($dt->reference_table) {
                $reference = DB::table($dt->reference_table)->get();
                $arrReferences[$dt->id] = json_encode($reference);
            }
        }
        return view('tabular.edit', [
            'page_title' => trans('Ubah Data Tabular'),
            'breadcrumb' => trans('Data').'|'.trans('Tabular').'|'.trans('Kelola Tabular').'|'.trans('Ubah Data Tabular'),
            'master' => $master,
            'detail' => $detail,
            'arr_reference' => $arrReferences,
            'data' => $data,
        ]);
    }

    public function update(Request $request, $id, $data_id) {
        $datval = new DataValidationController();
        // dd($request);
        $master = MasterTabular::where('id', $id)->first();
        $data = [];
        $fields = explode(',', $request->hdn_fields);
        foreach ($fields as $f) {
            $f2 = explode(':', $f);
            $data[$f2[0]] = $request['inp_' . $f2[0]];
        }
        // $data['user_id'] = Auth::user()->id;
        $data['modified_by'] = Auth::user()->username;
        $data['modified_date'] = now()->format('Y-m-d H:i:s.u'); // preserve the "timezoned" timestamp data to be inputted after validation
        if (Auth::user()->role == 'editor') {
            $param = array('id' => $data_id, 'type' => 'update', 'tabular' => $id, 'table' => $master->table_name, 'detail' => $data);
            $datval->genDataValidation('tabular', 'update', json_encode($param));
            $msg = trans('Menunggu validasi dari admin untuk perubahan data');
        } else {
            DB::table($master->table_name)->where('id', $data_id)->update($data);
            $msg = trans('Berhasil mengubah data tabular');
        }
        return redirect('/tabular/manage/' . $id)->with('successMsg', $msg);
    }

    public function destroy($id, $data_id) {
        $datval = new DataValidationController();
        $master = MasterTabular::where('id', $id)->first();
        if (Auth::user()->role == 'editor') {
            $param = array('id' => $data_id, 'type' => 'delete', 'tabular' => $id, 'table' => $master->table_name, 'detail' => '');
            $datval->genDataValidation('tabular', 'delete', json_encode($param));
            $msg = trans('Menunggu validasi dari admin untuk penghapusan data');
        } else {
            DB::table($master->table_name)->delete($data_id);
            $msg = trans('Berhasil menghapus data tabular');
        }
        return redirect('/tabular/manage/' . $id)->with('successMsg', $msg);
    }
}
