<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataValidation extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function user_inputt() {
        return $this->belongsTo(User::class, 'user_input');
    }

    public function validatorr() {
        return $this->belongsTo(User::class, 'validator');
    }

    public function article() {
        return $this->belongsTo(Article::class);
    }
}
