<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function show(User $user) {
        $data = Article::where(['user_id' => $user->id, 'status' => 'published'])->paginate(5);
        return view('article.byuser', [
            'page_title' => trans('Artikel'),
            'breadcrumb' => trans('Pokja PPS NTT') . '|' . trans('Artikel'),
            'data' => $data,
            'user' => $user,
        ]);
    }

    public function index() {
        return view('admin.user.index', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Manajemen Pengguna'),
            'breadcrumb' => trans('Pengaturan'),
            'active' => 'user',
            'data' => User::orderBy('id')->paginate(5),
        ]);
    }

    public function detail($id) {
        $phone = str_replace(' ', '_', trans('No. Telepon'));
        $email = str_replace(' ', '_', trans('Email'));
        $data = User::where('id', $id)->select('phone_no AS ' . $phone, 'email AS ' . $email)->first();
        return response()->json([
            'data' => $data,
        ]);
    }

    public function add() {
        return view('admin.user.add', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Tambah Pengguna'),
            'breadcrumb' => trans('Pengaturan'),
            'active' => 'user'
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
        $validatedData['password'] = bcrypt($validatedData['password']);
        $validatedData['role'] = $request->role;
        $validatedData['created_by'] = Auth::user()->username;
        $validatedData['modified_by'] = Auth::user()->username;
        User::create($validatedData);
        return redirect('/admin/user')->with('successMsg', trans('Berhasil menambahkan pengguna'));
    }

    public function edit($id) {
        return view('admin.user.edit', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Ubah Pengguna'),
            'breadcrumb' => trans('Pengaturan'),
            'data' => User::find($id),
            'active' => 'user'
        ]);
    }

    public function update(Request $request, $id) {
        $rules = [
            'name' => 'required|max:255',
            'phone_no' => 'required|numeric',
            'email' => 'required|email:dns|unique:users,email,' . $id,
        ];
        $validatedData = $request->validate($rules);
        $validatedData['role'] = $request->role;
        $validatedData['modified_by'] = Auth::user()->username;
        User::find($id)->update($validatedData);
        return redirect('/admin/user')->with('successMsg', trans('Berhasil mengubah pengguna'));
    }

    public function password($id) {
        return view('admin.user.password', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Edit Password'),
            'breadcrumb' => trans('Pengaturan'),
            'data' => User::find($id),
            'active' => 'user'
        ]);
    }

    public function updatepassword(Request $request, $id) {
        $rules = [ 'password' => 'required|confirmed|min:5|max:255' ];
        $validatedData = $request->validate($rules);
        $validatedData['password'] = bcrypt($validatedData['password']);
        $validatedData['modified_by'] = Auth::user()->username;
        User::find($id)->update($validatedData);
        return redirect('/admin/user')->with('successMsg', trans('Berhasil mengubah password pengguna'));
    }

    public function destroy($id) {
        User::destroy($id);
        return redirect('/admin/user')->with('successMsg', trans('Berhasil menghapus pengguna'));
    }
}
