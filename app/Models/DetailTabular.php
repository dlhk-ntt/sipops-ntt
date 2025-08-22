<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailTabular extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function masterTabular() {
        return $this->belongsTo(MasterTabular::class);
    }

    public function inputTabular() {
        return $this->hasMany(InputTabular::class);
    }

    public function referenceTabular() {
        return $this->hasOne(ReferenceTabular::class);
    }

    public function detailChart() {
        return $this->hasMany(DetailChart::class);
    }

    public function infobox() {
        return $this->hasMany(Infobox::class);
    }
}
