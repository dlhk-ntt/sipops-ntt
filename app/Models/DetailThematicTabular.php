<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailThematicTabular extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function masterThematicTabular() {
        return $this->belongsTo(MasterThematicTabular::class);
    }

    public function detailTabular() {
        return $this->belongsTo(DetailTabular::class);
    }
}
