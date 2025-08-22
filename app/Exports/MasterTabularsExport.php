<?php

namespace App\Exports;

use App\Models\DetailTabular;
use Maatwebsite\Excel\Concerns\FromCollection;
// use Maatwebsite\Excel\Concerns\Exportable;

class MasterTabularsExport implements FromCollection
{
    // use Exportable;
    protected $id;

    public function __construct($id) {
        $this->id = $id;
    }

    public function collection()
    {
        // return MasterTabular::all();
        $output = DetailTabular::query()->where('master_id', $this->id)->orderBy('order')->get(['name']);
        $arrDetail = ['No'];
        foreach ($output as $o) {
            array_push($arrDetail, $o->name);
        }
        $col = collect([$arrDetail]);
        return $col;
    }
}
