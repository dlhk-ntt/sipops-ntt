<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailChart extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function masterChart() {
        return $this->belongsTo(MasterChart::class);
    }

    public function detailTabular() {
        return $this->belongsTo(DetailTabular::class);
    }
}
