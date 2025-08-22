<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    // protected $fillable = [
    //     'name',
    //     'email',
    //     'password',
    // ];
    protected $guarded = ['id'];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public static function cntAdmin() {
        $query = DB::table('users')->where('role','admin')->count();
        return $query;
    }

    public function isAdmin() {
        return ($this->role == "admin" ? true : false);
    }

    // relation with other tables
    public function userLog() {
        return $this->hasMany(UserLog::class);
    }

    public function article() {
        return $this->hasMany(Article::class);
    }

    public function inputTabular() {
        return $this->hasMany(InputTabular::class);
    }

    public function inputValidation() {
        return $this->hasMany(DataValidation::class, 'user_input');
    }

    public function validator() {
        return $this->hasMany(DataValidation::class, 'validator');
    }
}
