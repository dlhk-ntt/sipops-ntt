<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function notifFrom() {
        return $this->belongsTo(User::class, 'from');
    }

    public function notifTo() {
        return $this->belongsTo(User::class, 'to');
    }

    public function validation() {
        return $this->belongsTo(DataValidation::class, 'validation_id');
    }
}
