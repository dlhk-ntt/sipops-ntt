<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterThematicTabular extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function detailThematicTabular() {
        return $this->hasMany(DetailThematicTabular::class);
    }

    public function masterTabular() {
        return $this->belongsTo(MasterTabular::class);
    }
}
