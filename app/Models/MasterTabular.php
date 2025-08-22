<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterTabular extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function detailTabular() {
        return $this->hasMany(DetailTabular::class);
    }

    public function inputTabular() {
        return $this->hasMany(InputTabular::class);
    }

    public function masterChart() {
        return $this->hasMany(MasterChart::class);
    }

    public function infobox() {
        return $this->hasMany(Infobox::class);
    }
}
