<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Visitor extends Model
{
    use HasFactory;
    protected $table = null;

    public function visitorToday() {
        return DB::table('shetabit_visits')
                ->whereRaw("to_char(created_at, 'yyyy-mm-dd') = to_char(current_timestamp, 'yyyy-mm-dd')")
                ->count();
    }

    public function visitorMonth() {
        return DB::table('shetabit_visits')
                ->whereRaw("to_char(created_at, 'yyyy-mm') = to_char(current_timestamp, 'yyyy-mm')")
                ->count();
    }

    public function visitorYear() {
        return DB::table('shetabit_visits')
                ->whereRaw("to_char(created_at, 'yyyy') = to_char(current_timestamp, 'yyyy')")
                ->count();
    }

    public function visitorAll() {
        return DB::table('shetabit_visits')->count();
    }
}
