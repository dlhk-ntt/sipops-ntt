<?php

namespace App\Http\Controllers;

use Exception;
use ZipArchive;
use Illuminate\Http\Request;
use Shapefile\ShapefileReader;
use Shapefile\ShapefileException;
use App\Models\ShpFileInteractive;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use App\Http\Controllers\Admin\UtilityController;

class ShpFileInteractiveController extends Controller
{
    public function index() {
        $data = ShpFileInteractive::orderBy('is_regional', 'desc')->orderBy('is_shown', 'desc')->orderBy('id')->get();
        return view ('admin.shpfile.index-in', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Manajemen Data Spasial'),
            'breadcrumb' => trans('Pengaturan'),
            'active' => 'shpfile',
            'data' => $data,
        ]);
    }

    public function detail($id) {
        $created_at = str_replace(' ', '_', trans('Diproses Pada'));
        $avail_fields = str_replace(' ', '_', trans('Kolom Tersedia'));
        $sel_fields = str_replace(' ', '_', trans('Kolom Terpilih'));
        $data = ShpFileInteractive::where('id', $id)->selectRaw("created_at AS " . $created_at . ", Replace(available_fields,',',', ') AS " . $avail_fields . ", Replace(selected_fields,',',', ') AS " . $sel_fields)->first();
        return response()->json([
            'data' => $data,
        ]);
    }

    public function add() {
        return view ('admin.shpfile.addinteractive', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Unggah Data Spasial').' - '.trans('Peta Interaktif'),
            'breadcrumb' => trans('Pengaturan'),
            'active' => 'shpfile',
        ]);
    }

    public function store(Request $request) {
        // dd($request);
        $destinationPath = 'shp-files-interactive';
        $fileshp = $request->file('shp_file');
        $fileshx = $request->file('shx_file');
        $filedbf = $request->file('dbf_file');
        $fileshpname = strtolower($fileshp->getClientOriginalName());
        $fileshxname = strtolower($fileshx->getClientOriginalName());
        $filedbfname = strtolower($filedbf->getClientOriginalName());
        $fileshpname_split = explode('.', $fileshpname);
        $table_name = str_replace('-', '_', str_replace(' ', '_', $fileshpname_split[0])) . '_interactive';

        if (Schema::hasTable($table_name)) {
            return redirect()->back()->with('errorMsg', trans('Tabel spasial sudah ada'));
        }

        $fileshp->move($destinationPath, $fileshpname);
        $fileshx->move($destinationPath, $fileshxname);
        $filedbf->move($destinationPath, $filedbfname);

        try {
            $Shapefile = new ShapefileReader($destinationPath . "/" . $fileshpname);
            $queryCreate = "";
            $queryIndex = "CREATE INDEX " . $table_name . "_geom_idx ON " . $table_name . " USING gist(geom)";
            $queryInsert = "INSERT INTO " . $table_name . " (#lstCols#) VALUES ";
            $lstQryInsert = "";
            $lstCols = "";

            while ($Geometry = $Shapefile->fetchRecord()) {
                if ($Geometry->isDeleted()) continue;
                $wkt = $Geometry->getWKT();
                $dataArray = $Geometry->getDataArray();

                if (!strlen($queryCreate) && !strlen($lstCols)) {
                    $queryCreate = "CREATE TABLE IF NOT EXISTS " . $table_name . " (idd serial,geom geometry";
                    $lstCols = "";
                    foreach ($dataArray as $key => $val) {
                        if (floatval($val) == $val) $queryCreate .= "," . strtolower($key) . " float8";
                            else $queryCreate .= "," . strtolower($key) . " varchar";
                        $lstCols .= (strlen($lstCols) ? "," : "") . strtolower($key);
                    }
                    $queryCreate .= ", primary key(id));";
                }
                $lstQryInsert .= (strlen($lstQryInsert) ? "," : "") . "('" . $wkt . "'";
                foreach ($dataArray as $key => $val) {
                    if (floatval($val) == $val) $lstQryInsert .= "," . floatval($val);
                    else if (strpos($val, "'")>-1) $lstQryInsert .= ",'" . str_replace("'", "''", $val) . "'";
                    else $lstQryInsert .= ",'" . $val . "'";
                }
                $lstQryInsert .= ")";
            }
            $queryInsert = str_replace('#lstCols#', "geom," . $lstCols, $queryInsert) . $lstQryInsert;
            try {
                DB::statement($queryCreate);
                DB::statement($queryIndex);
                DB::statement($queryInsert);
                $data['shp_filename'] = $fileshpname;
                $data['table_name'] = $table_name;
                $data['available_fields'] = $lstCols;
                $data['source'] = 'upload';
                $data['is_shown'] = 'no';
                $data['is_regional'] = 'no';
                $data['created_by'] = Auth::user()->username;
                $data['modified_by'] = Auth::user()->username;
                ShpFileInteractive::create($data);
                return redirect('/admin/shpfile-in')->with('successMsg', trans('Berhasil mengunggah file SHP'));
            } catch (Exception $e) {
                var_dump($e);
            }
        } catch (ShapefileException $e) {
            dd($e);
            echo "Error Type: " . $e->getErrorType()
                . "\nMessage: " . $e->getMessage()
                . "\nDetails: " . $e->getDetails();
        }
    }

    public function storezip(Request $request) {
        $util = new UtilityController();
        $destinationPath = 'shp-files-interactive';
        $filezip = $request->file('zip_file');
        $filename = strtolower($filezip->getClientOriginalName());
        $filename_split = explode('.', $filename);
        $table_name = str_replace('-', '_', str_replace(' ', '_', $filename_split[0])) . '_interactive';
        if (Schema::hasTable($table_name)) {
            return redirect()->back()->with('errorMsg', trans('Tabel spasial sudah ada').' '.$table_name);
        }
        $filezip->move($destinationPath, $filename);
        try {
            $zip = new ZipArchive();
            $zipOpen = $zip->open($destinationPath.'/'.$filename);
            if ($zipOpen === true) {
                $zip->extractTo($destinationPath.'/temp_extract');
                $files = scandir($destinationPath.'/temp_extract');
                $fileshp = glob($destinationPath.'/temp_extract/*.shp');
                $fileshx = glob($destinationPath.'/temp_extract/*.shx');
                $filedbf = glob($destinationPath.'/temp_extract/*.dbf');
                if (!count($fileshp) || !count($fileshx) || !count($filedbf)) {
                    $util->removeTempFiles($destinationPath.'/temp_extract');
                    return redirect()->back()->with('errorMsg', trans('File ZIP tidak sesuai dengan format yang diminta'));
                }
                try {
                    $Shapefile = new ShapefileReader($fileshp[0]);
                    $queryCreate = "";
                    $queryIndex = "CREATE INDEX " . $table_name . "_geom_idx ON " . $table_name . " USING gist(geom)";
                    $queryInsert = "INSERT INTO " . $table_name . " (#lstCols#) VALUES ";
                    $lstQryInsert = "";
                    $lstCols = "";
                    while($Geometry = $Shapefile->fetchRecord()) {
                        if ($Geometry->isDeleted()) continue;
                        $wkt = $Geometry->getWKT();
                        $dataArray = $Geometry->getDataArray();
                        if (!strlen($queryCreate) && !strlen($lstCols)) {
                            $queryCreate = "CREATE TABLE IF NOT EXISTS " . $table_name . " (id serial,geom geometry";
                            $lstCols = "";
                            foreach ($dataArray as $key => $val) {
                                if (floatval($val) == $val) $queryCreate .= "," . strtolower($key) . " float8";
                                    else $queryCreate .= "," . strtolower($key) . " varchar";
                                $lstCols .= (strlen($lstCols) ? "," : "") . strtolower($key);
                            }
                            $queryCreate .= ", primary key(id));";
                        }
                        $lstQryInsert .= (strlen($lstQryInsert) ? "," : "") . "('" . $wkt . "'";
                        foreach ($dataArray as $key => $val) {
                            if (floatval($val) == $val) $lstQryInsert .= "," . floatval($val);
                            else if (strpos($val, "'")>-1) $lstQryInsert .= ",'" . str_replace("'", "''", $val) . "'";
                            else $lstQryInsert .= ",'" . $val . "'";
                        }
                        $lstQryInsert .= ")";        
                    }
                    $queryInsert = str_replace('#lstCols#', "geom," . $lstCols, $queryInsert) . $lstQryInsert;
                    try {
                        DB::statement($queryCreate);
                        DB::statement($queryIndex);
                        DB::statement($queryInsert);
                        $data['shp_filename'] = $filename;
                        $data['table_name'] = $table_name;
                        $data['available_fields'] = $lstCols;
                        $data['source'] = 'upload';
                        $data['is_shown'] = 'no';
                        $data['is_regional'] = 'no';
                        $data['created_by'] = Auth::user()->username;
                        $data['modified_by'] = Auth::user()->username;
                        ShpFileInteractive::create($data);
                        $Shapefile = null;
                        $util->removeTempFiles($destinationPath.'/temp_extract');
                        return redirect('/admin/shpfile-in')->with('successMsg', trans('Berhasil mengunggah file SHP'));
                    } catch (Exception $e) {
                        dd($e);
                    }        
                } catch (ShapefileException $e) {
                    echo "Error Type: " . $e->getErrorType()
                    . "\nMessage: " . $e->getMessage()
                    . "\nDetails: " . $e->getDetails() . "<br>";
                }
            } else {
                return redirect()->back()->with('errorMsg', trans('File ZIP tidak sesuai dengan format yang diminta'));
            }
        } catch (Exception $e) {
            dd($e);
        }
    }

    public function edit($id) {
        return view('admin.shpfile.editinteractive', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Edit Data Spasial'),
            'breadcrumb' => trans('Pengaturan'),
            'data' => ShpFileInteractive::find($id),
            'active' => 'shpfile'
        ]);
    }

    public function update(Request $request, $id) {
        $sel_fields = [];
        if ($request->sel_fields) {
            foreach ($request->sel_fields as $s) {
                array_push($sel_fields, $s);
            }
        }
        $data['selected_fields'] = implode(",", $sel_fields);
        $data['is_regional'] = ($request->is_regional ? "yes" : "no");
        $data['is_shown'] = ($request->is_shown ? "yes" : "no");
        $data['modified_by'] = Auth::user()->username;
        ShpFileInteractive::find($id)->update($data);
        return redirect('/admin/shpfile-in')->with('successMsg', trans('Berhasil mengubah data spasial'));
    }

    public function preview($id) {
        $data = ShpFileInteractive::find($id);
        return view('admin.shpfile.previewinteractive', [
            'id' => $id,
            'data' => $data
        ]);
    }

    public function loadshp($id, $param = "") {
        $data = ShpFileInteractive::find($id);
        $fields = 'ST_AsGeoJSON(geom) AS geom,' . $data->available_fields;
        if ($param) {
            $where = base64_decode($param);
            if (strpos($where, 'daerah') > -1) {
                $wherea = explode(' AND ', $where);
                array_shift($wherea);
                $where = implode(' AND ', $wherea);
            }
        } else $where = "1=1";
        $shp = DB::table(strtolower($data->table_name))->whereRaw($where)->selectRaw($fields)->get();
        foreach ($shp as $s) {
            $props = array();
            foreach (explode(',', $data->available_fields) as $f) {
                $props[$f] = $s->$f;
            }
            $features[] = array(
                'type' => 'Feature',
                'geometry' => json_decode($s->geom),
                'properties' => $props
            );
        }
        $allfeature = array('type' => 'FeatureCollection', 'features' => $features);
        return response()->json($allfeature);
    }

    public function gettablename($id) {
        $table_name = ShpFileInteractive::find($id)['table_name'];
        return response()->json($table_name);
    }

    public function destroy($id) {
        $data = ShpFileInteractive::find($id);
        $qDelTable = "DROP TABLE IF EXISTS " . $data->table_name;
        try {
            DB::statement($qDelTable);
            ShpFileInteractive::destroy($id);
            return redirect('/admin/shpfile-in')->with('successMsg', trans('Berhasil menghapus data spasial'));
        } catch (Exception $e) {
            var_dump($e);
        }
    }
}
