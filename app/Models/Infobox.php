<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Infobox extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function masterTabular() {
        return $this->belongsTo(MasterTabular::class);
    }

    public function detailTabular() {
        return $this->belongsTo(DetailTabular::class);
    }
}
