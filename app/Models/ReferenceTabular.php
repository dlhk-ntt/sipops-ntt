<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReferenceTabular extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function detailTabular() {
        return $this->hasOne(DetailTabular::class);
    }
}
