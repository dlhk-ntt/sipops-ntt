<?php

namespace App\Http\Controllers\Admin;

use DateTime;
use Exception;
use Illuminate\Http\Request;
use App\Models\DetailTabular;
use App\Models\MasterTabular;
use App\Imports\TabularsImport;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MasterTabularsExport;
use App\Models\MasterThematicTabular;
use Illuminate\Support\Facades\Schema;

class MasterTabularController extends Controller
{
    public function index() {
        $data = MasterTabular::leftJoin('detail_tabulars', 'master_tabulars.id', 'detail_tabulars.master_id')
                    ->orderBy('status', 'asc')
                    ->orderBy('id')
                    ->groupBy('master_tabulars.id')
                    ->select(array('master_tabulars.*', DB::raw('COUNT(detail_tabulars.id) AS cnt')))
                    ->get();
        $data2 = MasterThematicTabular::get();
        return view('admin.tabular.index', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Struktur Tabular'),
            'breadcrumb' => trans('Pengaturan'),
            'active' => 'tabular',
            'data' => $data,
            'data2' => $data2
        ]);
    }

    public function add() {
        return view('admin.tabular.addmaster', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Tambah Master Tabular'),
            'breadcrumb' => trans('Pengaturan'),
            'active' => 'tabular'
        ]);
    }
    
    public function store(Request $request) {
        $rules = [
            'name' => 'required',
            'description' => 'required',
            'table_name' => 'alpha_dash',
        ];
        $validatedData = $request->validate($rules);
        $validatedData['description'] = $request->description;
        $validatedData['table_name'] = $request->table_name;
        $validatedData['status'] = 'active';
        $validatedData['created_by'] = Auth::user()->username;
        $validatedData['modified_by'] = Auth::user()->username;
        MasterTabular::create($validatedData);
        return redirect('/admin/tabular')->with('successMsg', trans('Berhasil menambahkan master tabular'));
    }
    
    public function edit($id) {
        return view('admin.tabular.editmaster', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Edit Master Tabular'),
            'breadcrumb' => trans('Pengaturan'),
            'data' => MasterTabular::find($id),
            'active' => 'tabular'
        ]);
    }
    
    public function update(Request $request, $id) {
        $rules = [
            'name' => 'required',
            'description' => 'required',
            'table_name' => 'alpha_dash',
        ];
        $validatedData = $request->validate($rules);
        $validatedData['description'] = $request->description;
        $validatedData['table_name'] = $request->table_name;
        $validatedData['status'] = ($request->status ? "active" : "inactive");
        $validatedData['modified_by'] = Auth::user()->username;
        MasterTabular::find($id)->update($validatedData);
        return redirect('/admin/tabular')->with('successMsg', trans('Berhasil mengubah master tabular'));
    }

    public function generatetable($id) {
        $data = MasterTabular::find($id);
        $detail = DetailTabular::leftJoin('reference_tabulars', 'detail_tabulars.id', 'reference_tabulars.detail_id')
                ->where('master_id', $id)->orderBy('order')->get();
        if (strlen($data->table_name) && count($detail)) {
            // dd($data);
            $check_enum = "SELECT 1 AS cek FROM pg_type WHERE typname = 'valid_status'";
            $sql_enum = "CREATE TYPE valid_status AS enum('new', 'unpublished','published')";
            $sql_create = "CREATE TABLE IF NOT EXISTS " . $data->table_name . " (id serial, ";
            foreach ($detail as $dt) {
                $field_name = str_replace(str_split('\\/:*?"<>|(){}-'), '', str_replace(' ', '_', $dt->name));
                switch ($dt->datatype) {
                    case 'string': $type = 'varchar'; break;
                    case 'integer': $type = 'int8'; break;
                    case 'float': $type = 'float8'; break;
                    case 'boolean': $type = 'boolean'; break;
                    case 'date': $type = 'date'; break;
                    case 'reference': $type = 'int8 references ' . $dt->reference_table . ' (id)'; break;
                }
                $sql_create .= $field_name . " " . $type . ", ";
            }
            $sql_create .= "user_id int8, status valid_status, published_at timestamp default null, created_by varchar, created_date timestamp, modified_by varchar, modified_date timestamp, primary key(id));";
            try {
                $test = DB::select($check_enum);
                if ($test == null) DB::statement($sql_enum);
                // dd($sql_create);
                DB::statement($sql_create);
                $dataUpdate['is_generated'] = 'yes';
                $dataUpdate['modified_by'] = Auth::user()->username;
                MasterTabular::find($id)->update($dataUpdate);
                return redirect('/admin/tabular')->with('successMsg', trans('Berhasil membuat tabel data tabular'));
            } catch (Exception $e) {
                var_dump($e);
            }
        } else {
            return redirect()->back()->with('errorMsg', trans('Tindakan ini tidak dapat dilakukan'));
        }
    }

    public function deletetable($id) {
        $data = MasterTabular::find($id);
        $sql_delete = "DROP TABLE IF EXISTS " . $data->table_name;
        try {
            DB::statement($sql_delete);
            $dataUpdate['is_generated'] = 'no';
            $dataUpdate['modified_by'] = Auth::user()->username;
            MasterTabular::find($id)->update($dataUpdate);
            return redirect('/admin/tabular')->with('successMsg', trans('Berhasil menghapus tabel data tabular'));
        } catch (Exception $e) {
            var_dump($e);
        }
}

    public function gettemplate($id) {
        $filename = str_replace(" ", "_", MasterTabular::find($id)->name);
        return Excel::download(new MasterTabularsExport($id), $filename . '.xlsx');
    }
    
    public function migrate($id) {
        return view('admin.tabular.migrate', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Migrasi Data Tabular'),
            'breadcrumb' => trans('Pengaturan'),
            'data' => MasterTabular::find($id),
            'active' => 'tabular'
        ]);
    }

    public function domigrate(Request $request, $id) {
        try {
            $file = $request->file('migration_file');
            $master = MasterTabular::find($id);
            $detail = DetailTabular::leftJoin('reference_tabulars', 'detail_tabulars.id', 'reference_tabulars.detail_id')
                    ->where('master_id', $id)->orderBy('order')->get();
            $keyfields = [];
            $lstfields = [];
            foreach ($detail as $dt) {
                $field_name = strtolower(str_replace(str_split('\\/:*?"<>|(){}-'), '', str_replace(' ', '_', $dt->name)));
                if ($dt->keyfield == 'yes')
                    if ($dt->datatype == 'reference') array_push($keyfields, $field_name."|ref|".$dt->reference_table);
                        elseif ($dt->datatype == 'date') array_push($keyfields, $field_name."|date");
                        else array_push($keyfields, $field_name);
                if ($dt->datatype == 'reference') array_push($lstfields, $field_name."|ref|".$dt->reference_table);
                    elseif ($dt->datatype == 'date') array_push($lstfields, $field_name."|date");
                    else array_push($lstfields, $field_name);
            }

            // delete existing data
            if ($request->chk_clear) {
                try {
                    DB::table($master->table_name)->truncate();
                } catch (Exception $e) {
                    dd($e);
                }
            }

            // converting data
            $dataxcl = Excel::toArray(new TabularsImport, $file->store('migrate'))[0];
            $dataconv = [];
            for ($i = 1; $i < count($dataxcl); $i++) {
                $datarow = [];
                for ($f = 0; $f < count($dataxcl[0]); $f++) {
                    $field_name = strtolower(str_replace(str_split('\\/:*?"<>|(){}-'), '', str_replace(' ', '_', $dataxcl[0][$f])));
                    $datarow[$field_name] = $dataxcl[$i][$f];
                }
                array_push($dataconv, $datarow);
            }

            for ($i = 0; $i < count($dataconv); $i++) {
                $where = [];
                $dataentry = [];
                // prepare data entry
                foreach ($lstfields as $f) {
                    $f2 = explode("|", $f);
                    if (count($f2)>1) {
                        if ($f2[1] == "ref") {
                            try {
                                $f3 = DB::table($f2[2])->where('name', $dataconv[$i][$f2[0]])->select('id')->first();
                                $dataentry[$f2[0]] = $f3->id;
                            } catch (Exception $e) {
                                return back()->with('errorMsg', trans('Kesalahan: Data referensi tidak ditemukan') . ': "' . $dataconv[$i][$f2[0]] . '", ' . trans('pada baris') . ' ' . $i+1);
                            }
                        } elseif ($f2[1] == "date") {
                            try {
                                // $date = strtotime($dataconv[$i][$f2[0]]);
                                // $date = date('Y-m-d', $dataconv[$i][$f2[0]]);
                                $date = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($dataconv[$i][$f2[0]]);
                                // dd($date);
                                if ($date)
                                    // $dataentry[$f2[0]] = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($dataconv[$i][$f2[0]]); 
                                    // $dataentry[$f2[0]] = date('Y-m-d', $date); 
                                    $dataentry[$f2[0]] = $date; 
                                else return back()->with('errorMsg', trans('Kesalahan format tanggal') . ': "' . $dataconv[$i][$f2[0]] . '", ' . trans('pada baris') . ' ' . $i+1);
                            } catch (Exception $e) {
                                dd($e);
                            }
                        }
                    } else $dataentry[$f2[0]] = $dataconv[$i][$f2[0]];
                }
                // check if data exist
                $cnt_k = 0;
                foreach ($keyfields as $k) {
                    $cnt_k++;
                    $k2 = explode("|", $k);
                    if (count($k2)>1) {
                        if ($k2[1] == "ref") {
                            try {
                                $k3 = DB::table($k2[2])->where('name', $dataconv[$i][$k2[0]])->select('id')->first();
                                array_push($where, $k2[0]."='".$k3->id."'");
                            } catch (Exception $e) {
                                return back()->with('errorMsg', trans('Kesalahan: Data referensi tidak ditemukan') . ': "' . $dataconv[$i][$k2[0]] . '", ' . trans('pada baris') . ' ' . $i+1);
                            }
                        } elseif ($k2[1] == "date") {
                            try {
                                $date = strtotime($dataconv[$i][$k2[0]]);
                                if ($date)
                                    // array_push($where, $k2[0]."='".\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($dataconv[$i][$k2[0]])."'"); 
                                    array_push($where, $k2[0]."='".$date."'");
                            } catch (Exception $e) {
                                dd($e);
                            }
                        }
                    } else {
                        if (strpos($dataconv[$i][$k2[0]], "'")>-1)
                            $strkey = str_replace("'", "''", $dataconv[$i][$k2[0]]);
                        else $strkey = $dataconv[$i][$k2[0]];
                        array_push($where, $k2[0]."='".$strkey."'");
                    }
                }
                if ($cnt_k)
                    $qCheck = "SELECT id FROM " . $master->table_name . " WHERE " . implode(" AND ", $where);
                else $qCheck = "SELECT id FROM " . $master->table_name . " WHERE 1=0";
                $checkData = DB::select($qCheck);
                if ($checkData == null) {
                    // insert new data
                    $dataentry['user_id'] = Auth::user()->id;
                    $dataentry['status'] = 'published';
                    $dataentry['published_at'] = now();
                    $dataentry['created_by'] = Auth::user()->username;
                    $dataentry['created_date'] = now();
                    $dataentry['modified_by'] = Auth::user()->username;
                    $dataentry['modified_date'] = now();
                    try {
                        DB::table($master->table_name)->insert($dataentry);
                    } catch (Exception $e) {
                        echo 'insert';
                        die($e);
                        // return back()->with('errorMsg', trans('Terjadi kesalahan '))
                    }
                } else {
                    // update existing data
                    $dataentry['modified_by'] = Auth::user()->username;
                    $dataentry['modified_date'] = now();
                    try {
                        DB::table($master->table_name)->where('id', $checkData[0]->id)->update($dataentry);
                    } catch (Exception $e) {
                        echo 'update';
                        die($e);
                    }
                }
            }
            return redirect('/admin/tabular')->with('successMsg', trans('Berhasil mengunggah data tabular'));
        } catch (Exception $e) {
            $errmsg = $e->getMessage();
            if (strpos($errmsg, 'Undefined array key') > -1) {
                $key = substr($errmsg, strpos($errmsg, '"'));
                $msg = trans('Kolom tidak ditemukan') . ': ' . str_replace('_', ' ', $key);
            } else $msg = trans('Terjadi kesalahan');
            // var_dump($msg);
            dd($e);
            return back()->with('errorMsg', $msg);
        }
    }
    
    public function destroy($id) {
        $data = MasterTabular::find($id);
        if (Schema::hasTable($data->table_name)) {
            $cnt = DB::table($data->table_name)->count();
            if ($cnt >= 0) {
                return redirect()->back()->with('errorMsg', trans('Tindakan ini tidak dapat dilakukan') . '. ' . trans('Tabel target masih ada'));
            }
        }
        $cntDtl = DetailTabular::where('master_id', $id)->select(DB::raw('COUNT(detail_tabulars.id) AS cnt'))->first();
        if ($cntDtl->cnt > 0) {
            return redirect()->back()->with('errorMsg', trans('Tindakan ini tidak dapat dilakukan') . '. ' . trans('Masih terdapat detail tabular untuk master tabular terpilih'));    
        }
        MasterTabular::destroy($id);
        return redirect('/admin/tabular')->with('successMsg', trans('Berhasil menghapus master tabular'));
    }
}
