<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    public function show(Category $category) {
        $data = Article::where(['category_id' => $category->id, 'status' => 'published'])->paginate(5);
        $categories = Category::get();
        return view('category.index', [
            'page_title' => trans('Artikel'),
            'breadcrumb' => trans('Pokja PPS NTT') . "|" . trans('Artikel'),
            'data' => $data,
            'category' => $category->id,
            'categories' => $categories
        ]);
    }

    public function index() {
        return view('admin.category.index', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Kategori Artikel'),
            'breadcrumb' => trans('Pengaturan'),
            'active' => 'referencedata',
            'data' => Category::orderBy('id')->paginate(5),
        ]);
    }
    
    public function add() {
        return view('admin.category.add', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Tambah Kategori'),
            'breadcrumb' => trans('Pengaturan'),
            'active' => 'referencedata'
        ]);
    }

    public function store(Request $request) {
        $rules = [
            'name' => 'unique:categories|required',
            'slug' => 'unique:categories|required'
        ];
        $validatedData = $request->validate($rules);
        $validatedData['created_by'] = Auth::user()->username;
        $validatedData['modified_by'] = Auth::user()->username;
        Category::create($validatedData);
        return redirect('/admin/category')->with('successMsg', trans('Berhasil menambahkan kategori'));
    }

    public function edit($id) {
        return view('admin.category.edit', [
            'page_title' => trans('Pengaturan'),
            'page_title2' => trans('Edit Kategori'),
            'breadcrumb' => trans('Pengaturan'),
            'data' => Category::find($id),
            'active' => 'referencedata'
        ]);
    }

    public function update(Request $request, $id) {
        $rules = [
            'name' => 'required|unique:categories,name,' . $id,
            'slug' => 'required|unique:categories,slug,' . $id,
        ];
        $validatedData = $request->validate($rules);
        $validatedData['modified_by'] = Auth::user()->username;
        Category::find($id)->update($validatedData);
        return redirect('/admin/category')->with('successMsg', trans('Berhasil mengubah kategori'));
    }

    public function destroy($id) {
        Category::destroy($id);
        return redirect('/admin/category')->with('successMsg', trans('Berhasil menghapus kategori'));
    }
}
