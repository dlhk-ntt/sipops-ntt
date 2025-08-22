<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    public function index() {
        return view('auth.register', [
            'page_title' => trans('Daftar')
        ]);
    }

    public function store(Request $request) {
        $rules = [
            'username' => 'unique:users|required|max:255',
            'name' => 'required|max:255',
            'phone_no' => 'required|numeric',
            'email' => 'required|email:dns|unique:users',
            'password' => 'required|confirmed|min:5|max:255'
        ];
        $validatedData = $request->validate($rules);
        // $validatedData['password'] = bcrypt('ICRAF' . $validatedData['password'] . 'l4l');
        $validatedData['password'] = bcrypt($validatedData['password']);
        $validatedData['role'] = 'admin';
        $validatedData['created_by'] = 'system';
        $validatedData['modified_by'] = 'system';
        User::create($validatedData);
        return redirect('/login')->with('registerSuccess', trans('Pendaftaran berhasil. Silakan masuk'));
    }
}
