<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\DetailChart;
use App\Models\MasterChart;
use Illuminate\Http\Request;
use App\Models\ReferenceTabular;
use Illuminate\Support\Facades\DB;
use SplFixedArray;

class ChartController extends Controller
{
    public function index() {
        $data = MasterChart::where('status','active')->orderBy('id')->paginate(5);
        return view('chart.index', [
            'page_title' => trans('Grafik'),
            'breadcrumb' => trans('Data').'|'.trans('Grafik'),
            'data' => $data,
        ]);
    }

    public function detail($id) {
        $data = $this->genchart($id, true);
        // dd($data);
        $data_dec = json_decode($data->getContent());
        // $data_dec = json_decode( preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $data->getContent()), true );
        // var_dump($data->getContent());
        // var_dump(json_last_error());
        // dd($data_dec);
        return view('chart.detail', [
            'page_title' => trans('Detail Grafik'),
            'breadcrumb' => trans('Data').'|'.trans('Grafik').'|'.trans('Detail Grafik'),
            'data' => $data_dec,
        ]);
    }

    public function getlistchart() {
        $data = MasterChart::select('id', 'name')->get();
        return response()->json($data);
    }

    public function getchart($id) {
        $data = MasterChart::where('id', $id)->select('id', 'name')->first();
        return response()->json($data);
    }

    public function genchart($id, $ret_data = false) {
        $master = MasterChart::find($id);
        $detail = DetailChart::where('master_id', $id)->get();
        $query = 'SELECT #FIELD# FROM #TABLE# #GROUP# #ORDER#';
        $fields = [];
        $used_fields = [];
        $fields_display = [];
        $colnames = [];
        $Xs = [];
        $Ys = [];
        $join = [];
        $join_fields = [];
        $nogroup = [];
        $y_ref = false;
        foreach ($detail as $dt) {
            $field_name = strtolower(str_replace(str_split('\\/:*?"<>|(){}-'), '', str_replace(' ', '_', $dt->detailtabular->name)));
            if ($dt->detailtabular->datatype == 'reference') {
                $ref = ReferenceTabular::where('detail_id', $dt->detailtabular->id)->first();
                array_push($join, $ref->reference_table);
                array_push($join_fields, $ref->reference_table . '.id = main.' . $field_name);
                array_push($fields, $ref->reference_table . '.name AS ' . $field_name);
                array_push($fields_display, $field_name);
                array_push($used_fields, $ref->reference_table . '.name');
                if ($dt->sum_value) {
                    $colnames[$field_name] = $dt->detailtabular->name;
                    array_push($fields, 'COUNT(' . $field_name . ') AS cnt_' . $field_name);
                    array_push($fields_display, 'cnt_' . $field_name);
                    array_push($nogroup, $field_name);
                    array_push($Ys, $field_name);
                }
            } else {
                array_push($used_fields, $field_name);
                if ($dt->sum_value) {
                    array_push($nogroup, $field_name);
                    if (in_array($dt->detailtabular->datatype, ['integer', 'float'])) {
                        array_push($fields, 'SUM('.$field_name.') AS sum_' . $field_name);
                        array_push($fields_display, 'sum_' . $field_name);
                    } else {
                        array_push($fields, 'COUNT(' . $field_name . ') AS cnt_' . $field_name);
                        array_push($fields_display, 'cnt_' . $field_name);
                    }
                } else {
                    array_push($fields, $field_name);
                    array_push($fields_display, $field_name);
                }

            }
            if ($dt->axis == 'X') {
                array_push($Xs, $field_name);
                $colnames[$field_name] = $dt->detailtabular->name;
            } else {
                if ($dt->sum_value) {
                    if (in_array($dt->detailtabular->datatype, ['integer', 'float'])) {
                        array_push($Ys, 'sum_' . $field_name);
                        $colnames['sum_' . $field_name] = $dt->detailtabular->name;
                    } else {
                        array_push($Ys, 'cnt_' . $field_name);
                        if ($dt->detailtabular->datatype == 'reference') {
                            $colnames['cnt_' . $field_name] = 'Jumlah';
                            $y_ref = true;
                        } else $colnames['cnt_' . $field_name] = $dt->detailtabular->name;
                    }
                } else {
                    array_push($Ys, $field_name);
                    $colnames[$field_name] = $dt->detailtabular->name;
                }
            }
        }
        $group = array_diff($used_fields, $nogroup);
        $query = str_replace('#FIELD#', implode(',', $fields), $query);
        if (count($join)) {
            $table = implode(' CROSS JOIN ', $join);
            $table .= ' LEFT JOIN ' . $master->mastertabular->table_name . ' AS main ON ' . implode(' AND ', $join_fields);
        } else {
            $table = $master->mastertabular->table_name . ' AS main';
        }
        if (count($group)) {
            $group2 = 'GROUP BY ' . implode(',', $group);
            $order = 'ORDER BY ' . implode(',', $group);
        } else {
            $group2 = '';
            $order = '';
        }
        $query = str_replace('#TABLE#', $table, $query);
        $query = str_replace('#GROUP#', $group2, $query);
        $query = str_replace('#ORDER#', $order, $query);
        try {
            $label = [];
            if ($y_ref) {
                $dataseries = [];
                $cols = DB::table($join[count($join)-1])->distinct('name')->get();
                if ($master->chart_type != 'pie') {
                    foreach ($cols as $c) {
                        $dataseries[$c->name] = [];
                    }
                }
            } else $dataseries = array_fill(0, count($Ys), []);
            if ($y_ref || $master->chart_type == 'pie') $datasets = [];
                else $datasets = array_fill(0, count($Ys), []);
            $data = DB::select($query);
            foreach ($data as $d) {
                foreach ($Xs as $x) {
                    if (!in_array($d->$x, $label)) array_push($label, $d->$x);
                }
                if ($y_ref) {
                    if ($master->chart_type == 'pie')
                        array_push($dataseries, ($d->{$Ys[1]} != NULL ? floatval($d->{$Ys[1]}) : 0));
                    else array_push($dataseries[$d->{$Ys[0]}], ($d->{$Ys[1]} != NULL ? floatval($d->{$Ys[1]}) : 0));
                } else {
                    if ($master->chart_type == 'pie') {
                        for ($i=0; $i < count($Ys); $i++) {
                            $dataseries[$i] = ($d->{$Ys[$i]} != NULL ? floatval($d->{$Ys[$i]}) : 0);
                        }
                    } else {
                        for ($i=0; $i < count($Ys); $i++) {
                            array_push($dataseries[$i], ($d->{$Ys[$i]} != NULL ? floatval($d->{$Ys[$i]}) : 0));
                        }
                    }
                }
            }
            if ($y_ref) {
                if ($master->chart_type == 'pie') {
                    $col = [];
                    foreach ($cols as $c) {
                        array_push($col, $c->name);
                    }
                    $label = $col;
                    $set['data'] = $dataseries;
                    array_push($datasets, $set);
                } else {
                    foreach ($cols as $c) {
                        $set = [];
                        $set['label'] = $c->name;
                        $set['data'] = $dataseries[$c->name];
                        array_push($datasets, $set);
                    }
                }
            } else {
                if ($master->chart_type == 'pie') {
                    $label = [];
                    foreach ($colnames as $c) {
                        array_push($label, $c);
                    }
                    $set['data'] = $dataseries;
                    array_push($datasets, $set);
                } else {
                    for ($i=0; $i < count($Ys); $i++) {
                        $datasets[$i]['label'] = $colnames[$Ys[$i]];
                        $datasets[$i]['data'] = $dataseries[$i];
                    }
                }
            }
            if ($ret_data) $result = [$label, $datasets, $master->name, $master->description, $master->chart_type, $colnames, $fields_display, $data];
                else $result = [$label, $datasets, $master->name, '', $master->chart_type];
            return response()->json($result);
        } catch (Exception $e) {
            dd($e);
            return redirect()->back()->with('errorMsg', trans('Terjadi kesalahan'));
        }
    }
}
