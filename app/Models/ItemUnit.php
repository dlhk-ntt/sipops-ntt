<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemUnit extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function commodity() {
        return $this->hasMany(Commodity::class);
    }
}
