<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commodity extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function kpsGroup() {
        return $this->belongsTo(KpsGroup::class);
    }

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function itemUnit() {
        return $this->belongsTo(ItemUnit::class);
    }

    public function kabkota() {
        return $this->belongsTo(Kabkota::class);
    }
    
    public function provinsi() {
        return $this->belongsTo(Provinsi::class);
    }
}
