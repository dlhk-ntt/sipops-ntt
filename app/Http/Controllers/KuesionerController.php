<?php

namespace App\Http\Controllers;

use App\Models\Kuesioner;
use App\Models\ShpFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KuesionerController extends Controller
{
    public function show($id) {
        $id = explode('-', base64_decode($id));
        $shp = ShpFile::where('is_regional', 'yes')->first();
        // dd($desa);
        $desa = DB::table($shp->table_name)->where(['kdprov' => $id[0], 'kdkab' => $id[1], 'kdkec' => $id[2], 'kddesa' => $id[3]])->first();
        // dd($skema_desa);
        $pertanyaan = [];
        foreach (explode(', ', $desa->skema_ps) as $s) {
            $kuesioner = Kuesioner::where('skema_ps', $s)->orderBy('order')->get();
            // array_push($pertanyaan, $kuesioner);
            $pertanyaan[$s] = $kuesioner;
        }
        // dd($pertanyaan);
        return view ('kuesioner.show', [
            'id' => $id,
            'desa' => $desa,
            'pertanyaan' => $pertanyaan,
            'page_title' => trans('Kuesioner'),
        ]);
    }
}
