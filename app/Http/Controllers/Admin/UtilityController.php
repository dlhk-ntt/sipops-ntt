<?php

namespace App\Http\Controllers\Admin;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class UtilityController extends Controller
{
    // to be used with table podes_2019_ntt
    public function import_data_ntt($what) {
        try {
            if ($what == 'kec') {
                $cnt = DB::table('kecamatans')->select(DB::raw('COUNT(id) AS cnt'))->first();
                if ($cnt->cnt > 0) echo 'Data kecamatan sudah diimpor';
                else {
                    $field_ref1 = 'kdkab';
                    $field_ref2 = 'nmkab';
                    $field1 = 'kdkec';
                    $field2 = 'nmkec';
                    $fields = [$field_ref1, $field1, $field2];
                    $data_ref = DB::table('kabkotas')->orderBy('name')->get();
                    foreach ($data_ref as $dr) {
                        if (str_contains($dr->name, 'Kota ')) $name = strtoupper(substr($dr->name, 5));
                            else $name = strtoupper($dr->name);
                        $kode = $dr->kode_kabkota;
                        $data = DB::table('podes_2019_ntt')->where([$field_ref2 => $name, $field_ref1 => $kode])->select($fields)->distinct()->orderBy($field2)->get();
                        foreach ($data as $d) {
                            $data_insert['name'] = $d->nmkec;
                            $data_insert['kabkota_id'] = $dr->id;
                            $data_insert['kode_kabkota'] = $d->kdkab;
                            $data_insert['kode_kec'] = $d->kdkec;
                            $data_insert['created_by'] = 'system';
                            $data_insert['modified_by'] = 'system';
                            $data_insert['created_at'] = now();
                            $data_insert['updated_at'] = now();
                            DB::table('kecamatans')->insert($data_insert);
                        }
                    }
                    echo 'Berhasil mengimpor data kecamatan';
                }
            } else if ($what == 'desa') {
                $cnt = DB::table('desas')->select(DB::raw('COUNT(id) AS cnt'))->first();
                if ($cnt->cnt > 0) echo 'Data desa sudah diimpor';
                else {
                    $field_ref1 = 'kdkec';
                    $field_ref2 = 'nmkec';
                    $field1 = 'kddesa';
                    $field2 = 'nmdesa';
                    $fields = [$field_ref1, $field1, $field2];
                    $data_ref = DB::table('kecamatans')->orderBy('name')->get();
                    foreach ($data_ref as $dr) {
                        $name = strtoupper($dr->name);
                        $kode = $dr->kode_kec;
                        $data = DB::table('podes_2019_ntt')->where([$field_ref2 => $name, $field_ref1 => $kode])->select($fields)->distinct()->orderBy($field2)->get();
                        foreach ($data as $d) {
                            $data_insert['name'] = $d->nmdesa;
                            $data_insert['kecamatan_id'] = $dr->id;
                            $data_insert['kode_kec'] = $d->kdkec;
                            $data_insert['kode_desa'] = $d->kddesa;
                            $data_insert['created_by'] = 'system';
                            $data_insert['modified_by'] = 'system';
                            $data_insert['created_at'] = now();
                            $data_insert['updated_at'] = now();
                            DB::table('desas')->insert($data_insert);
                        }
                    }
                    echo 'Berhasil mengimpor data desa';
                }
            } else {
                echo 'Operasi tidak dapat dilakukan';
            }
        } catch (Exception $e) {
            dd($e);
            return 'Operasi tidak dapat dilakukan';
        }
    }

    public function removeTempFiles($target) {
        try {
            if (is_dir($target)) {
                $files = glob($target.'/*');
                foreach ($files as $f) {
                    $this->removeTempFiles($f);
                }
                rmdir($target);
            } else if (is_file($target)) {
                unlink($target);
            }
        } catch (Exception $e) {
            dd($e);
        }
    }

}
